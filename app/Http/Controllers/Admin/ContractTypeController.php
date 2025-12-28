<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContractType;
use App\Http\Requests\Admin\StoreContractTypeRequest;
use App\Http\Requests\Admin\UpdateContractTypeRequest;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ContractTypeController extends Controller
{
    public function __construct()
    {
        $this->middleware('can:view_contract_types');
    }

    public function index(Request $request): View
    {
        $query = ContractType::query();

        if ($search = $request->query('search')) {
            $query->where('name', 'like', "%{$search}%")
                ->orWhere('description', 'like', "%{$search}%");
        }

        if ($active = $request->query('active')) {
            $query->where('is_active', $active === 'true');
        }

        $contractTypes = $query->sorted()
            ->paginate(20)
            ->appends($request->query());

        return view('admin.contract-types.index', compact('contractTypes'));
    }

    public function create(): View
    {
        return view('admin.contract-types.create');
    }

    public function store(StoreContractTypeRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = \Illuminate\Support\Str::slug($data['name']);

        ContractType::create($data);

        return redirect()
            ->route('admin.contract-types.index')
            ->with('success', 'نوع قرارداد با موفقیت ایجاد شد.');
    }

    public function show(ContractType $contractType): View
    {
        $contractType->load([
            'contracts' => function($query) {
                $query->orderBy('created_at', 'desc')->limit(10);
            }
        ]);

        return view('admin.contract-types.show', compact('contractType'));
    }

    public function edit(ContractType $contractType): View
    {
        return view('admin.contract-types.edit', compact('contractType'));
    }

    public function update(UpdateContractTypeRequest $request, ContractType $contractType): RedirectResponse
    {
        $data = $request->validated();

        if ($contractType->name !== $data['name']) {
            $data['slug'] = \Illuminate\Support\Str::slug($data['name']);
        }

        $contractType->update($data);

        return redirect()
            ->route('admin.contract-types.show', $contractType)
            ->with('success', 'نوع قرارداد با موفقیت بروزرسانی شد.');
    }

    public function destroy(ContractType $contractType): RedirectResponse
    {
        $this->authorize('delete', $contractType);

        // بررسی آیا قراردادی از این نوع وجود دارد
        if ($contractType->contracts()->exists()) {
            return back()->with('error',
                'این نوع قرارداد در حال استفاده است و نمی‌توان آن را حذف کرد.'
            );
        }

        $contractType->delete();

        return redirect()
            ->route('admin.contract-types.index')
            ->with('success', 'نوع قرارداد با موفقیت حذف شد.');
    }

    public function toggleStatus(ContractType $contractType): RedirectResponse
    {
        $this->authorize('update', $contractType);

        $contractType->update([
            'is_active' => !$contractType->is_active
        ]);

        $status = $contractType->is_active ? 'فعال' : 'غیرفعال';

        return back()->with('success', "نوع قرارداد {$status} شد.");
    }
}
