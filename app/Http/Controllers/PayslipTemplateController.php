<?php
// app/Http/Controllers/PayslipTemplateController.php

namespace App\Http\Controllers;

use App\Models\PayslipTemplate;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PayslipTemplateController extends Controller
{
    public function index(Request $request)
    {
        $accountId = auth()->user()->account_id;
        
        $templates = PayslipTemplate::where('account_id', $accountId)
            ->orderBy('is_default', 'desc')
            ->orderBy('name')
            ->paginate($request->get('perPage', 15));
        
        return view('payslip-templates.index', compact('templates'));
    }

    public function create()
    {
        $availableFields = PayslipTemplate::getAvailableFields();
        return view('payslip-templates.create', compact('availableFields'));
    }

    public function store(Request $request)
    {
        $accountId = auth()->user()->account_id;
        
        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:payslip_templates,code,NULL,id,account_id,' . $accountId,
            'template_type' => 'required|in:standard,compact,detailed,custom',
            'fields_config' => 'required|array',
            'is_default' => 'boolean'
        ]);
        
        $template = PayslipTemplate::create([
            'uuid' => Str::uuid(),
            'account_id' => $accountId,
            'name' => $request->name,
            'code' => $request->code,
            'description' => $request->description,
            'template_type' => $request->template_type,
            'header_settings' => $request->header_settings ?? [],
            'fields_config' => $request->fields_config,
            'layout_settings' => $request->layout_settings ?? [],
            'color_settings' => $request->color_settings ?? [],
            'font_settings' => $request->font_settings ?? [],
            'is_default' => $request->boolean('is_default'),
            'is_active' => true
        ]);
        
        return redirect()
            ->route('payslip-templates.index')
            ->with('success', 'Payslip template created successfully');
    }

    public function edit($uuid)
    {
        $accountId = auth()->user()->account_id;
        
        $template = PayslipTemplate::where('account_id', $accountId)
            ->where('uuid', $uuid)
            ->firstOrFail();
        
        $availableFields = PayslipTemplate::getAvailableFields();
        
        return view('payslip-templates.edit', compact('template', 'availableFields'));
    }

    public function update(Request $request, $uuid)
    {
        $accountId = auth()->user()->account_id;
        
        $template = PayslipTemplate::where('account_id', $accountId)
            ->where('uuid', $uuid)
            ->firstOrFail();
        
        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:payslip_templates,code,' . $template->id . ',id,account_id,' . $accountId,
            'template_type' => 'required|in:standard,compact,detailed,custom',
            'fields_config' => 'required|array',
            'is_default' => 'boolean'
        ]);
        
        $template->update([
            'name' => $request->name,
            'code' => $request->code,
            'description' => $request->description,
            'template_type' => $request->template_type,
            'header_settings' => $request->header_settings ?? [],
            'fields_config' => $request->fields_config,
            'layout_settings' => $request->layout_settings ?? [],
            'color_settings' => $request->color_settings ?? [],
            'font_settings' => $request->font_settings ?? [],
            'is_default' => $request->boolean('is_default')
        ]);
        
        return redirect()
            ->route('payslip-templates.index')
            ->with('success', 'Payslip template updated successfully');
    }

    public function destroy($uuid)
    {
        $accountId = auth()->user()->account_id;
        
        $template = PayslipTemplate::where('account_id', $accountId)
            ->where('uuid', $uuid)
            ->firstOrFail();
        
        if ($template->is_default) {
            return redirect()->back()->with('error', 'Cannot delete default template');
        }
        
        $template->delete();
        
        return redirect()
            ->route('payslip-templates.index')
            ->with('success', 'Payslip template deleted successfully');
    }
    
    public function setDefault($uuid)
    {
        $accountId = auth()->user()->account_id;
        
        // Remove current default
        PayslipTemplate::where('account_id', $accountId)
            ->where('is_default', true)
            ->update(['is_default' => false]);
        
        // Set new default
        PayslipTemplate::where('account_id', $accountId)
            ->where('uuid', $uuid)
            ->update(['is_default' => true]);
        
        return redirect()
            ->back()
            ->with('success', 'Default template updated');
    }
    
    public function preview($uuid)
    {
        $accountId = auth()->user()->account_id;
        
        $template = PayslipTemplate::where('account_id', $accountId)
            ->where('uuid', $uuid)
            ->firstOrFail();
        
        return view('payslip-templates.preview', compact('template'));
    }
}