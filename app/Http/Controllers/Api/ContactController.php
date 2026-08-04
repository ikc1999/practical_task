<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use App\Http\Requests\StoreContactRequest;
use App\Http\Requests\UpdateContactRequest;

/**
 * Controller managing Contact CRUD operations.
 */
class ContactController extends Controller
{
    use AuthorizesRequests;

    /**
     * Create a new ContactController instance and authorize resource actions.
     */
    public function __construct()
    {
        $this->authorizeResource(Contact::class, 'contact');
    }

    /**
     * Display a listing of all contacts.
     *
     * @return \Illuminate\Http\JsonResponse List of contact records.
     */
    public function index()
    {
        // RLS handles the filtering at DB level
        return response()->json(Contact::all());
    }

    /**
     * Store a newly created contact in storage.
     *
     * @param Request $request Incoming HTTP request with contact payload.
     * @return \Illuminate\Http\JsonResponse Created contact resource.
     */
    public function store(StoreContactRequest $request)
    {
        $validated = $request->validated();

        $contact = Contact::create($validated);
        return response()->json($contact, 201);
    }

    /**
     * Display the specified contact.
     *
     * @param Contact $contact The target contact model instance.
     * @return \Illuminate\Http\JsonResponse The contact resource.
     */
    public function show(Contact $contact)
    {
        return response()->json($contact);
    }

    /**
     * Update the specified contact in storage.
     *
     * @param Request $request Incoming HTTP request with updated fields.
     * @param Contact $contact The target contact model instance to update.
     * @return \Illuminate\Http\JsonResponse The updated contact resource.
     */
    public function update(UpdateContactRequest $request, Contact $contact)
    {
        $validated = $request->validated();

        $contact->update($validated);
        return response()->json($contact);
    }

    /**
     * Remove the specified contact from storage.
     *
     * @param Contact $contact The target contact model instance to delete.
     * @return \Illuminate\Http\JsonResponse Empty response with 204 No Content status.
     */
    public function destroy(Contact $contact)
    {
        $contact->delete();
        return response()->json(null, 204);
    }
}
