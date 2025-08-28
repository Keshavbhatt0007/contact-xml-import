<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use SimpleXMLElement;
use Exception;

class ContactController extends Controller
{

    public function index()
    {
        $contacts = Contact::with('uploader')->orderBy('created_at', 'desc')->paginate(15);
        return view('contacts.index', compact('contacts'));
    }

    public function create()
    {
        return view('contacts.create');
    }

    public function store(Request $request)
    {   
            $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20|unique:contacts,phone'
        ]);

        Contact::create([
            'name' => $request->name,
            'phone' => $request->phone,
            'uploader_id' => auth()->user()->id
        ]);
        
        return redirect()->route('contacts.index')
            ->with('success', 'Contact created successfully.');
    }

    public function show(Contact $contact)
    {
        return view('contacts.view', compact('contact'));
    }

    public function edit(Contact $contact)
    {
        return view('contacts.edit', compact('contact'));
    }

    public function update(Request $request, Contact $contact)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20|unique:contacts,phone,' . $contact->id
        ]);

        $contact->update($request->only(['name', 'phone']));
        
        return redirect()->route('contacts.index')
            ->with('success', 'Contact updated successfully.');
    }

    public function destroy(Contact $contact)
    {
        $contact->delete();
        
        return redirect()->route('contacts.index')
            ->with('success', 'Contact deleted successfully.');
    }

    public function import()
    {
        return view('contacts.import');
    }

    public function processImport(Request $request)
    {
       // dd($request->all());
        $request->validate([
            'xml_file' => [
                'required',
                'file',
                'max:2048',
                 function ($attribute, $value, $fail) {
                if ($value->getClientOriginalExtension() !== 'xml') {
                    $fail('The file must be an XML document.');
                }
                
                $content = file_get_contents($value->path());
                if (@simplexml_load_string($content) === false) {
                    $fail('The file must contain valid XML content.');
                }
            }]
        ]);

        try {
            $xmlContent = file_get_contents($request->file('xml_file')->path());
            $xml = new SimpleXMLElement($xmlContent);
            
            $importedCount = 0;
            $errors = [];
            
            foreach ($xml->contact as $contactXml) {
                try {
                    // Clean up encoding issues
                    $name = $this->cleanString((string)$contactXml->name);
                    $phone = (string)$contactXml->phone;
                    
                    // Skip if contact already exists
                    $existingContact = Contact::where('phone', $phone)->first();
                    if ($existingContact) {
                        $errors[] = "Contact with phone {$phone} already exists.";
                        continue;
                    }
                    
                    Contact::create([
                        'name' => $name,
                        'phone' => $phone,
                        'uploader_id' => auth()->user()->id
                    ]);
                    
                    $importedCount++;
                } catch (Exception $e) {
                    $errors[] = "Error importing contact: " . $e->getMessage();
                }
            }
            
            $message = "{$importedCount} contacts imported successfully.";
            if (!empty($errors)) {
                $message .= " " . count($errors) . " contacts had errors.";
            }
            
            return redirect()->route('contacts.index')
                ->with('success', $message)
                ->with('errors', $errors);
                
        } catch (Exception $e) {
            return redirect()->back()
                ->with('error', 'Error processing XML file: ' . $e->getMessage());
        }
    }

    private function cleanString($string)
    {
        // Handle common encoding issues
        $string = html_entity_decode($string, ENT_QUOTES, 'UTF-8');
        $string = mb_convert_encoding($string, 'UTF-8', 'auto');
        
        // Replace common problematic characters
        $replacements = [
            'Ã¤' => 'ä', 'Ã¶' => 'ö', 'Ã¼' => 'ü',
            'Ä°' => 'İ', 'Ä±' => 'ı', 'Åž' => 'Ş',
            'ÅŸ' => 'ş', 'Ç' => 'Ç', 'Ã§' => 'ç',
            'Ä°' => 'İ', 'Äž' => 'Ğ', 'ÄŸ' => 'ğ',
            'Ãœ' => 'Ü', 'Ã–' => 'Ö'
        ];
        
        return str_replace(array_keys($replacements), array_values($replacements), $string);
    }
}