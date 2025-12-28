<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Document;
use App\Models\Customer;
use App\Models\Contract;
use App\Models\Device;
use App\Http\Requests\Admin\StoreDocumentRequest;
use App\Services\CustomerService;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Storage; // اضافه کردن use statement

class DocumentController extends Controller
{
    public function __construct(
        protected CustomerService $customerService
    ) {
        $this->middleware('can:view_documents');
    }

    public function index(Request $request): View
    {
        $query = Document::with(['documentable', 'user']);

        if ($search = $request->query('search')) {
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('file_name', 'like', "%{$search}%");
            });
        }

        if ($type = $request->query('type')) {
            $query->where('type', $type);
        }

        if ($documentableType = $request->query('documentable_type')) {
            $query->where('documentable_type', $documentableType);
        }

        if ($documentableId = $request->query('documentable_id')) {
            $query->where('documentable_id', $documentableId);
        }

        $documents = $query->orderBy('created_at', 'desc')
            ->paginate(30)
            ->appends($request->query());

        return view('admin.documents.index', compact('documents'));
    }

    public function create(Request $request): View
    {
        $customers = Customer::active()->get();
        $contracts = Contract::active()->get();
        $devices = Device::active()->get();

        $documentableType = $request->query('documentable_type');
        $documentableId = $request->query('documentable_id');

        return view('admin.documents.create', compact(
            'customers',
            'contracts',
            'devices',
            'documentableType',
            'documentableId'
        ));
    }

    public function store(StoreDocumentRequest $request): RedirectResponse
    {
        $model = $this->getDocumentableModel(
            $request->documentable_type,
            $request->documentable_id
        );

        $document = $this->customerService->uploadDocument(
            $model,
            $request->validated(),
            auth()->id()
        );

        return redirect()
            ->to($this->getRedirectUrl($model))
            ->with('success', 'مدرک با موفقیت آپلود شد.');
    }

    public function show(Document $document): View
    {
        $document->load(['documentable', 'user']);

        return view('admin.documents.show', compact('document'));
    }

    public function destroy(Document $document): RedirectResponse
    {
        $this->authorize('delete', $document);

        $redirectUrl = $this->getRedirectUrl($document->documentable);
        $this->customerService->deleteDocument($document);

        return redirect()
            ->to($redirectUrl)
            ->with('success', 'مدرک با موفقیت حذف شد.');
    }

    public function download(Document $document)
    {
        // استفاده صحیح از facade Storage
        if (!Storage::disk('public')->exists($document->file_path)) {
            abort(404, 'فایل یافت نشد.');
        }

        return Storage::disk('public')->download($document->file_path, $document->file_name);
    }

    private function getDocumentableModel(string $type, int $id)
    {
        return match($type) {
            'customer' => Customer::findOrFail($id),
            'contract' => Contract::findOrFail($id),
            'device' => Device::findOrFail($id),
            default => abort(400, 'نوع سند نامعتبر است.')
        };
    }

    private function getRedirectUrl($model): string
    {
        return match(get_class($model)) {
            Customer::class => route('admin.customers.show', $model),
            Contract::class => route('admin.contracts.show', $model),
            Device::class => route('admin.devices.show', $model),
            default => route('admin.documents.index')
        };
    }
}
