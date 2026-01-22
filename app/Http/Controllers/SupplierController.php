<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use App\Models\SupplierContact;
use App\Services\SupplierContactService;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    public function __construct(
        private SupplierContactService $supplierContactService
    ) {}

    public function index()
    {
        try {
            $suppliers = Supplier::with('contacts')->where('is_active', true)->get();
            return $this->successResponse($suppliers, 'Suppliers retrieved successfully');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Fetching suppliers');
        }
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string',
                'code' => 'required|string|unique:suppliers,code',
                'address' => 'nullable|string',
                'phone' => 'nullable|string',
                'email' => 'nullable|email',
                'notes' => 'nullable|string',
                'contacts' => 'required|array|min:1',
                'contacts.*.name' => 'required|string',
                'contacts.*.phone' => 'required|string',
                'contacts.*.email' => 'nullable|email',
                'contacts.*.position' => 'nullable|string',
                'contacts.*.is_primary' => 'boolean',
                'contacts.*.contact_method' => 'required|in:whatsapp,email,phone,sms',
            ]);

            $supplier = Supplier::create([
                'name' => $validated['name'],
                'code' => $validated['code'],
                'address' => $validated['address'] ?? null,
                'phone' => $validated['phone'] ?? null,
                'email' => $validated['email'] ?? null,
                'notes' => $validated['notes'] ?? null,
                'is_active' => true,
            ]);

            // Create contacts
            foreach ($validated['contacts'] as $contactData) {
                $contact = SupplierContact::create([
                    'supplier_id' => $supplier->id,
                    'name' => $contactData['name'],
                    'phone' => $contactData['phone'],
                    'email' => $contactData['email'] ?? null,
                    'position' => $contactData['position'] ?? null,
                    'is_primary' => $contactData['is_primary'] ?? false,
                    'contact_method' => $contactData['contact_method'],
                ]);

                // Otomatis hubungi supplier ketika contact didaftarkan
                if ($contact->is_primary) {
                    try {
                        $this->supplierContactService->contactSupplierOnRegistration($contact);
                    } catch (\Exception $e) {
                        // Log but don't fail creation
                        \Log::warning('Failed to contact supplier on registration: ' . $e->getMessage());
                    }
                }
            }

            return $this->successResponse($supplier->load('contacts'), 'Supplier berhasil ditambahkan', 201);
        } catch (\Exception $e) {
            return $this->handleException($e, 'Creating supplier');
        }
    }

    public function show(Supplier $supplier)
    {
        try {
            return $this->successResponse($supplier->load('contacts', 'priceQueries.rawMaterial'), 'Supplier retrieved successfully');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Fetching supplier');
        }
    }

    public function update(Request $request, Supplier $supplier)
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string',
                'code' => 'required|string|unique:suppliers,code,' . $supplier->id,
                'address' => 'nullable|string',
                'phone' => 'nullable|string',
                'email' => 'nullable|email',
                'notes' => 'nullable|string',
                'is_active' => 'boolean',
                'contacts' => 'nullable|array',
                'contacts.*.name' => 'required_with:contacts|string',
                'contacts.*.phone' => 'required_with:contacts|string',
                'contacts.*.email' => 'nullable|email',
                'contacts.*.position' => 'nullable|string',
                'contacts.*.is_primary' => 'boolean',
                'contacts.*.contact_method' => 'required_with:contacts|in:whatsapp,email,phone,sms',
            ]);

            // Update supplier
            $supplier->update([
                'name' => $validated['name'],
                'code' => $validated['code'],
                'address' => $validated['address'] ?? null,
                'phone' => $validated['phone'] ?? null,
                'email' => $validated['email'] ?? null,
                'notes' => $validated['notes'] ?? null,
                'is_active' => $validated['is_active'] ?? $supplier->is_active,
            ]);

            // Update contacts if provided
            if (isset($validated['contacts']) && is_array($validated['contacts'])) {
                // Delete existing contacts
                $supplier->contacts()->delete();

                // Create new contacts
                foreach ($validated['contacts'] as $contactData) {
                    $contact = SupplierContact::create([
                        'supplier_id' => $supplier->id,
                        'name' => $contactData['name'],
                        'phone' => $contactData['phone'],
                        'email' => $contactData['email'] ?? null,
                        'position' => $contactData['position'] ?? null,
                        'is_primary' => $contactData['is_primary'] ?? false,
                        'contact_method' => $contactData['contact_method'],
                    ]);

                    // Contact supplier if primary
                    if ($contact->is_primary) {
                        try {
                            $this->supplierContactService->contactSupplierOnRegistration($contact);
                        } catch (\Exception $e) {
                            // Log but don't fail update
                            \Log::warning('Failed to contact supplier on update: ' . $e->getMessage());
                        }
                    }
                }
            }

            return $this->successResponse($supplier->fresh()->load('contacts'), 'Supplier berhasil diupdate');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Updating supplier');
        }
    }

    public function destroy(Supplier $supplier)
    {
        try {
            $supplier->delete();
            return $this->successResponse(null, 'Supplier berhasil dihapus');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Deleting supplier');
        }
    }
}
