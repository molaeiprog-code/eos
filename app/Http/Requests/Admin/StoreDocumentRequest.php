<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreDocumentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('upload_documents');
    }

    public function rules(): array
    {
        return [
            'documentable_type' => ['required', 'in:customer,contract,device'],
            'documentable_id' => ['required', 'integer'],
            'title' => ['required', 'string', 'max:255'],
            'file' => ['required', 'file', 'max:5120', 'mimes:jpg,jpeg,png,gif,pdf,doc,docx,xls,xlsx'],
            'type' => ['required', 'in:contract,receipt,invoice,warranty,installation_certificate,maintenance_report,identity,legal,other'],
            'description' => ['nullable', 'string', 'max:1000'],
            'is_public' => ['nullable', 'boolean'],
            'expiry_date' => ['nullable', 'date']
        ];
    }

    public function messages(): array
    {
        return [
            'file.max' => 'حجم فایل نباید بیشتر از 5 مگابایت باشد.',
            'file.mimes' => 'فقط فایل‌های تصویر، PDF، Word و Excel مجاز هستند.',
            'documentable_type.in' => 'نوع سند باید یکی از موارد: مشتری، قرارداد یا دستگاه باشد.'
        ];
    }

    public function attributes(): array
    {
        return [
            'documentable_type' => 'نوع سند',
            'documentable_id' => 'شناسه سند',
            'title' => 'عنوان',
            'file' => 'فایل',
            'type' => 'نوع',
            'description' => 'توضیحات',
            'expiry_date' => 'تاریخ انقضا'
        ];
    }
}
