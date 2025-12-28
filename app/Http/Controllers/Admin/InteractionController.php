<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Interaction;
use App\Models\Customer;
use App\Http\Requests\Admin\StoreInteractionRequest;
use App\Services\CustomerService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InteractionController extends Controller
{
    public function __construct(
        protected CustomerService $customerService
    ) {
        $this->middleware('can:view_interactions');
    }

    public function index(Request $request): View
    {
        $query = Interaction::with(['customer', 'user']);

        if ($search = $request->query('search')) {
            $query->where(function($q) use ($search) {
                $q->where('subject', 'like', "%{$search}%")
                    ->orWhere('content', 'like', "%{$search}%")
                    ->orWhereHas('customer', function($q) use ($search) {
                        $q->where('company_name', 'like', "%{$search}%");
                    });
            });
        }

        if ($type = $request->query('type')) {
            $query->where('type', $type);
        }

        if ($customer = $request->query('customer_id')) {
            $query->where('customer_id', $customer);
        }

        if ($date = $request->query('date')) {
            $query->whereDate('interaction_date', $date);
        }

        $interactions = $query->orderBy('interaction_date', 'desc')
            ->paginate(30)
            ->appends($request->query());

        $customers = Customer::active()->get();

        return view('admin.interactions.index', compact('interactions', 'customers'));
    }

    public function create(Request $request): View
    {
        $customers = Customer::active()->get();
        $customerId = $request->query('customer');

        return view('admin.interactions.create', compact('customers', 'customerId'));
    }

    public function store(StoreInteractionRequest $request): RedirectResponse
    {
        $customer = Customer::findOrFail($request->customer_id);

        $interaction = $this->customerService->addInteraction(
            $customer,
            $request->validated(),
            auth()->id()
        );

        return redirect()
            ->route('admin.customers.show', $customer)
            ->with('success', 'تعامل با موفقیت ثبت شد.');
    }

    public function show(Interaction $interaction): View
    {
        $interaction->load(['customer', 'user']);

        return view('admin.interactions.show', compact('interaction'));
    }

    public function destroy(Interaction $interaction): RedirectResponse
    {
        $this->authorize('delete', $interaction);

        $customerId = $interaction->customer_id;
        $interaction->delete();

        return redirect()
            ->route('admin.customers.show', $customerId)
            ->with('success', 'تعامل با موفقیت حذف شد.');
    }
}
