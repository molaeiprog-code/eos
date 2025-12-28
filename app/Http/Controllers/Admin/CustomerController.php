<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Http\Requests\Admin\StoreCustomerRequest;
use App\Http\Requests\Admin\UpdateCustomerRequest;
use App\Services\CustomerService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CustomerController extends Controller
{
    public function __construct(
        protected CustomerService $customerService
    ) {
        $this->middleware('can:view_customers');
    }

    public function index(): View
    {
        $customers = Customer::with(['branch', 'activeContract'])
            ->filter(request(['search', 'status', 'branch_id']))
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('admin.customers.index', compact('customers'));
    }

    public function show(Customer $customer): View
    {
        $customer->load([
            'contracts' => function ($query) {
                $query->orderBy('created_at', 'desc');
            },
            'appointments' => function ($query) {
                $query->orderBy('scheduled_at', 'desc')->limit(10);
            },
            'payments' => function ($query) {
                $query->orderBy('created_at', 'desc')->limit(10);
            },
            'devices',
            'tickets'
        ]);

        return view('admin.customers.show', compact('customer'));
    }

    public function store(StoreCustomerRequest $request)
    {
        // داده‌ها به صورت خودکار اعتبارسنجی شده‌اند
        $validated = $request->validated();

        // استفاده از داده‌ها
        Customer::create($validated);

        return redirect()->route('customers.index');
    }

    public function update(UpdateCustomerRequest $request, Customer $customer)
    {
        $customer->update($request->validated());

        return redirect()->route('customers.show', $customer);
    }

    public function contracts(Customer $customer): View
    {
        $contracts = $customer->contracts()->paginate(15);

        return view('admin.customers.contracts', compact('customer', 'contracts'));
    }
}
