<?php

namespace App\Http\Controllers\Admin\Property;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Property\StoreDocumentRequest;
use App\Models\Property;
use App\Models\PropertyDocument;
use App\Services\PropertyService;
use Illuminate\Http\Request;
use Session;

class PropertyDocumentController extends Controller
{
    public function __construct(protected PropertyService $properties) {}

    public function deleteDocument(Request $request, $id, $columnName)
    {
        if ($request->ajax()) {
            $doc = PropertyDocument::find($id);

            if ($doc) {
                $this->properties->deleteDocumentColumn($doc, $columnName);
            }
        }
    }

    public function index()
    {
        return redirect('/admin');
    }

    public function create()
    {
        return redirect('/admin');
    }

    public function store(StoreDocumentRequest $request, $propertyId)
    {
        $property = Property::findOrFail($propertyId);

        $files = [];
        foreach (['lal_purja', 'ghar_naksa', 'trace_naksa', 'blueprint', 'charkilla', 'tax_receipt'] as $field) {
            if ($request->hasFile($field)) {
                $files[$field] = $request->file($field);
            }
        }

        $this->properties->storeWebDocuments($property, $files, false);

        Session::flash('success', 'Property Documents Has Been Updated!');

        return redirect()->back()->with('tabName', 'documents');
    }

    public function show($id)
    {
        return redirect('/admin');
    }

    public function edit($id)
    {
        return redirect('/admin');
    }

    public function update(Request $request, $id)
    {
        return redirect('/admin');
    }

    public function destroy($id)
    {
        return redirect('/admin');
    }
}
