<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Contract;
use App\Models\Customer;
use App\Models\ContractType;
use App\Http\Requests\Admin\StoreContractRequest;
use App\Http\Requests\Admin\UpdateContractRequest;
use App\Http\Requests\Admin\RenewContractRequest;
use App\Services\ContractService;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ContractController extends Controller
{
    public function __construct(
        protected ContractService $contractService
    ) {
        $this->middleware('can:view_contracts');
    }

    public function index(Request $request): View
    {
        $query = Contract::with(['customer', 'contractType']);

        if ($search = $request->query('search')) {
            $query->where(function($q) use ($search) {
                $q->where('contract_number', 'like', "%{$search}%")
                    ->orWhere('title', 'like', "%{$search}%")
                    ->orWhereHas('customer', function($q) use ($search) {
                        $q->where('company_name', 'like', "%{$search}%")
                            ->orWhere('phone', 'like', "%{$search}%");
                    });
            });
        }

        if ($status = $request->query('status')) {
            $query->where('status', $status);
        }

        if ($type = $request->query('type_id')) {
            $query->where('contract_type_id', $type);
        }

        $contracts = $query->orderBy('created_at', 'desc')
            ->paginate(20)
            ->appends($request->query());

        $contractTypes = ContractType::active()->get();

        return view('admin.contracts.index', compact('contracts', 'contractTypes'));
    }

    public function create(Request $request): View
    {
        $customers = Customer::active()->get();
        $contractTypes = ContractType::active()->get();
        $customerId = $request->query('customer');

        return view('admin.contracts.create', compact('customers', 'contractTypes', 'customerId'));
    }

    public function store(StoreContractRequest $request): RedirectResponse
    {
        $contract = $this->contractService->createContract($request->validated());

        return redirect()
            ->route('admin.contracts.show', $contract)
            ->with('success', 'قرارداد با موفقیت ایجاد شد.');
    }

    public function show(Contract $contract): View
    {
        $contract->load([
            'customer',
            'contractType',
            'payments' => function($q) {
                $q->orderBy('created_at', 'desc');
            },
            'documents',
            'services.service'
        ]);

        return view('admin.contracts.show', compact('contract'));
    }

    public function edit(Contract $contract): View
    {
        $contract->load(['customer', 'contractType']);
        $contractTypes = ContractType::active()->get();

        return view('admin.contracts.edit', compact('contract', 'contractTypes'));
    }

    public function update(UpdateContractRequest $request, Contract $contract): RedirectResponse
    {
        $contract->update($request->validated());

        return redirect()
            ->route('admin.contracts.show', $contract)
            ->with('success', 'قرارداد با موفقیت بروزرسانی شد.');
    }

    public function renew(RenewContractRequest $request, Contract $contract): RedirectResponse
    {
        $newContract = $this->contractService->renewContract($contract, $request->validated());

        return redirect()
            ->route('admin.contracts.show', $newContract)
            ->with('success', 'قرارداد با موفقیت تمدید شد.');
    }

    public function destroy(Contract $contract): RedirectResponse
    {
        $this->authorize('delete', $contract);

        $contract->delete();

        return redirect()
            ->route('admin.contracts.index')
            ->with('success', 'قرارداد با موفقیت حذف شد.');
    }

    public function sendExpiryAlert(Contract $contract): RedirectResponse
    {
        $this->authorize('update', $contract);

        $notificationService = app(NotificationService::class);
        $sent = $notificationService->sendContractExpiryAlert($contract);

        if ($sent) {
            return back()->with('success', 'هشدار اتمام قرارداد ارسال شد.');
        }

        return back()->with('error', 'خطا در ارسال هشدار.');
    }

    public function expiringSoon(Request $request): View
    {
        $days = $request->query('days', 30);
        $expiringContracts = $this->contractService->getExpiringContracts($days);

        return view('admin.contracts.expiring', compact('expiringContracts', 'days'));
    }
}
