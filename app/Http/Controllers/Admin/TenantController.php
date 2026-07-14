<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Tenant;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Services\TenantMigrationService;
use Illuminate\Support\Facades\Hash;

class TenantController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tenants = Tenant::latest()->get();

        return view('admin.tenants.index', compact('tenants'));
    }

    /**
     * Show the form for creating a new tenant.
     */
    public function create()
    {
        return view('admin.tenants.create');
    }

    /**
     * Store a newly created tenant.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'company_name' => 'required|string|max:255',
            'email' => 'required|email|unique:tenants,email',
        ]);

        DB::beginTransaction();

        try {

            $schemaName = 'tenant_' . Str::lower(Str::random(8));

            $tenant = Tenant::create([
                'name'         => $request->name,
                'company_name' => $request->company_name,
                'email'        => $request->email,
                'schema_name'  => $schemaName,
                'status'       => true,
            ]);

            // Create PostgreSQL Schema
            DB::statement("CREATE SCHEMA \"$schemaName\"");

            // Create Users & Tasks tables inside tenant schema
            app(TenantMigrationService::class)->migrate($schemaName);
            DB::statement("SET search_path TO \"$schemaName\", public");


DB::table('tenant_users')->insert([

    'name' => $request->name,

    'email' => $request->email,

    'password' => Hash::make('123456'),

    'created_at' => now(),

    'updated_at' => now(),

]);

            DB::commit();

            return redirect()
                ->route('tenants.index')
                ->with('success', 'Tenant created successfully.');

        } catch (\Exception $e) {

            DB::rollBack();

            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
{
    $tenant = Tenant::findOrFail($id);

    return view('admin.tenants.edit', compact('tenant'));
}

    /**
     * Update the specified resource.
     */
    public function update(Request $request, $id)
{
    $request->validate([
        'name' => 'required',
        'company_name' => 'required',
        'email' => 'required|email',
    ]);

    $tenant = Tenant::findOrFail($id);

    $tenant->update([
        'name' => $request->name,
        'company_name' => $request->company_name,
        'email' => $request->email,
    ]);

    return redirect()
        ->route('tenants.index')
        ->with('success', 'Tenant Updated Successfully');
}

    /**
     * Remove the specified resource.
     */
   public function destroy(string $id)
{
    $tenant = Tenant::findOrFail($id);

    $tenant->delete();

    return redirect()
        ->route('tenants.index')
        ->with('success', 'Tenant Deleted Successfully');
}
}