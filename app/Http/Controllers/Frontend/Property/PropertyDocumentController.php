<?php

namespace App\Http\Controllers\Frontend\Property;

use App\Http\Controllers\Controller;
use App\Http\Requests\Frontend\Property\PropertyDocumentRequest;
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

    public function storeDocument(PropertyDocumentRequest $request, $propertyId)
    {
        $property = Property::findOrFail($propertyId);
        $files = [];

        foreach (['lal_purja', 'ghar_naksa', 'trace_naksa', 'blueprint', 'charkilla', 'tax_receipt'] as $field) {
            if ($request->hasFile($field)) {
                $files[$field] = $request->file($field);
            }
        }

        $this->properties->storeWebDocuments($property, $files, true);

        Session::flash('success', 'Property Documents Has Been Updated!');

        return redirect()->back()->with('tabName', 'document-id');
    }
}
