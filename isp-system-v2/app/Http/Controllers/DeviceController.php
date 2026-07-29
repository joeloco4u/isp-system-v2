<?php

namespace App\Http\Controllers;

use App\Models\Device;
use App\Models\Client;
use Illuminate\Http\Request;

class DeviceController extends Controller
{
    public function index()
    {
        $devices = Device::with('client')->latest()->paginate(10);
        return view('devices.index', compact('devices'));
    }

    public function create()
    {
        $clients = Client::where('status', 'active')->get();
        return view('devices.create', compact('clients'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'mac_code' => 'required|unique:devices',
            'brand' => 'required',
            'model' => 'required',
            'status' => 'required|in:assigned,available',
            'client_id' => 'nullable|exists:clients,id',
        ]);

        Device::create($validated);

        return redirect()->route('devices.index')->with('success', 'Device created successfully.');
    }

    public function show(Device $device)
    {
        return view('devices.show', compact('device'));
    }

    public function edit(Device $device)
    {
        $clients = Client::where('status', 'active')->get();
        return view('devices.edit', compact('device', 'clients'));
    }

    public function update(Request $request, Device $device)
    {
        $validated = $request->validate([
            'mac_code' => 'required|unique:devices,mac_code,' . $device->id,
            'brand' => 'required',
            'model' => 'required',
            'status' => 'required|in:assigned,available',
            'client_id' => 'nullable|exists:clients,id',
        ]);

        $device->update($validated);

        return redirect()->route('devices.index')->with('success', 'Device updated successfully.');
    }

    public function destroy(Device $device)
    {
        $device->delete();

        return redirect()->route('devices.index')->with('success', 'Device deleted successfully.');
    }
}
