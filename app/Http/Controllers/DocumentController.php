<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Http\Resources\DocumentResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class DocumentController extends Controller
{
    use AuthorizesRequests;
    public function index()
    {
        $user = Auth::user();

        // Return JSON response when not authenticate
        if (!$user) {
            return response()->json(['message' => 'Unauthenticated'], 401);
        }

        $query = Document::query();

        // Department Filter logic
        if (!$user->hasRole('admin')) {
            $query->where('department_id', $user->department_id);
            $query->where(function ($q) use ($user) {
                $q->where('department_id', $user->department_id) // My department
                  ->orWhere('access_level', 'Public');         // Or anyone's public files
            });
            

            if (!$user->hasRole('manager')) {
                $query->where('access_level', '!=', 'Confidential');
            }
        }

        $documents = $query->latest()->with(['category', 'department', 'uploader'])->get();

        // Return JSON data
        return response()->json([
            'status' => 'success',
            'data' => DocumentResource::collection($documents)
        ]);
    }

    public function store(Request $request)
    {
        $this->authorize('create', Document::class);
        
        //return response()->json(['debug' => 'Reached the controller!']);
        
        // Validation (Laravel automatically returns JSON errors for APIs)
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'file' => 'required|file|mimes:pdf,docx,jpg,png|max:10240',
            'category_id' => 'required|exists:documents_category,id',
            'access_level' => 'required|in:Public,Internal,Confidential',
        ]);

        if ($request->hasFile('file')) {
            $file = $request->file('file');
        
        // 2. Physical Storage (Server decides the path)
            $path = $file->store('documents', 'public'); // Stored in storage/app/public/documents

        // 3. Manual Assignment (Bypasses $fillable)
            $document = new Document();
            $document->title        = $validated['title'];
            $document->file_path    = $path; // Set by server, not $request
            $document->file_name    = $file->getClientOriginalName();
            $document->file_type    = $file->getClientOriginalExtension();
            $document->category_id  = $validated['category_id'];
            $document->department_id = Auth::user()->department_id;
            $document->uploaded_by   = Auth::id();
            $document->access_level  = $validated['access_level'];
        
            $document->save(); // Commit to database

            // 3. Return JSON and 201 "Created" status
            return response()->json([
                'message' => 'Document uploaded successfully!',
                'data' => new DocumentResource($document)
            ], 201);
        }

        return response()->json(['message' => 'File upload failed.'], 400);
    }

    public function download(Document $document){
        // 1. Authorization: This triggers the 'view' method in DocumentPolicy
        // It checks if the user is in the right Dept and has the right Role
        $this->authorize('view', $document);

        // 2. Check if file exists on disk
        if (!Storage::disk('public')->exists($document->file_path)) {
            return response()->json(['message' => 'File not found on server.'], 404);
        }

        // 3. Return the file as a download
        $extension = pathinfo($document->file_path, PATHINFO_EXTENSION);
        $docNamewithExtension = $document->title . '.' . $extension;

        // Use the public disk to get the full path to the file
        $filePath = Storage::disk('public')->path($document->file_path);
        // Increment download count (optional)
        $document->increment('download_count');
        // Return the file as a download response
        return response()->download($filePath, $docNamewithExtension);
    }

    public function destroy(Document $document)
    {
        // 1. Authorization: Check the 'delete' policy 
        $this->authorize('delete', $document);

        // 3. Delete the record from the database
        $document->delete();

        return response()->json([
            'message' => 'Document and physical file deleted successfully.'
        ], 200);
    }

    // RESTORE a deleted document
    public function restore($id) 
    {
        // Use $id because route model binding doesn't find deleted items by default
        $document = Document::withTrashed()->findOrFail($id);
        $this->authorize('restore', $document);

        $document->restore();

        return response()->json(['message' => 'Document restored successfully.']);
    }

    // PERMANENTLY DELETE (The point of no return)
    public function forceDelete($id)
    {
        $document = Document::withTrashed()->findOrFail($id);
        $this->authorize('forceDelete', $document);

        // 1. Delete the physical file now
        if (Storage::exists($document->file_path)) {
            Storage::delete($document->file_path);
        }

        // 2. Delete the database row permanently
        $document->forceDelete();

        return response()->json(['message' => 'Document permanently erased.']);
    }

    public function update(Request $request, Document $document){
        // 1. Authorization (Checks 'update' in DocumentPolicy)
        $this->authorize('update', $document);

        // 2. Validation
        
        $validated = $request->validate([
            'title'        => 'sometimes|required|string|max:255',
            'category_id'  => 'sometimes|required|exists:document_categories,id',
            'access_level' => 'sometimes|required|in:Public,Internal,Confidential',
            'description'  => 'nullable|string',
        ]);

        // 3. Apply changes manually
        if ($request->has('title')) {
            $document->title = $validated['title'];
        }
        if ($request->has('category_id')) {
            $document->category_id = $validated['category_id'];
        }
        if ($request->has('access_level')) {
            $document->access_level = $validated['access_level'];
        }
        if ($request->has('description')) {
            $document->description = $validated['description'];
        }

        $document->save();

        return response()->json([
            'message' => 'Document updated successfully!',
            'data' => new DocumentResource($document)
        ],200);
    }
}