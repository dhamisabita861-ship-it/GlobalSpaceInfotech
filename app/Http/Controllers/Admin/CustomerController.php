<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\HandlesImageUploads;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CustomerRequest;
use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    use HandlesImageUploads;

    public function index(Request $request)
    {
        $search = trim((string) $request->get('q'));

        $customers = Customer::withCount('projects')
            ->when($search, function ($query) use ($search) {
                $query->where(function ($builder) use ($search) {
                    $builder->where('company_name', 'like', "%{$search}%")
                        ->orWhere('contact_person', 'like', "%{$search}%")
                        ->orWhere('website', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.customers.index', compact('customers', 'search'));
    }

    public function create()
    {
        return view('admin.customers.form', ['customer' => new Customer()]);
    }

    public function store(CustomerRequest $request)
    {
        $data = $request->validated();
        $data['status'] = $request->boolean('status');
        $data['logo'] = $this->storeImage($request, 'logo', 'customers');

        Customer::create($data);

        return redirect()->route('admin.customers.index')->with('success', 'Customer created successfully.');
    }

    public function show(Customer $customer)
    {
        return view('admin.crud.show', [
            'title' => $customer->company_name,
            'resource' => 'customers',
            'model' => $customer,
            'image' => $customer->logo_url,
            'fields' => [
                'Website' => $customer->website,
                'Contact person' => $customer->contact_person,
                'Projects' => $customer->projects()->count(),
                'Status' => $customer->status ? 'Active' : 'Inactive',
                'Description' => $customer->description,
                'Created' => optional($customer->created_at)->format('M j, Y H:i'),
                'Updated' => optional($customer->updated_at)->format('M j, Y H:i'),
            ],
        ]);
    }

    public function edit(Customer $customer)
    {
        return view('admin.customers.form', compact('customer'));
    }

    public function update(CustomerRequest $request, Customer $customer)
    {
        $data = $request->validated();
        $data['status'] = $request->boolean('status');
        $data['logo'] = $this->storeImage($request, 'logo', 'customers', $customer->logo);

        $customer->update($data);

        return redirect()->route('admin.customers.index')->with('success', 'Customer updated successfully.');
    }

    public function destroy(Customer $customer)
    {
        $this->deleteImage($customer->logo);
        $customer->delete();

        return redirect()->route('admin.customers.index')->with('success', 'Customer deleted.');
    }
}
