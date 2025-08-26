<?php

namespace App\Http\Controllers;

use App\Models\Offer;
use Illuminate\Http\Request;

class OfferController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'company_name' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'company_logo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'phone_number' => 'required|string|max:20',
            'website_url' => 'nullable|url|max:255',
            'title' => 'required|string|max:255',
            'interest_rate' => 'required|numeric|min:0|max:100',
            'description' => 'required|string',
        ]);
    
        if ($request->hasFile('company_logo')) {
            $validated['company_logo'] = $request->file('company_logo')->store('company_logos', 'public');
        } else {
            $validated['company_logo'] = null; 
        }
    
        $validated['user_id'] = auth()->id();
    
        Offer::create($validated);
    
        return redirect()->route('offers.post')->with('success', 'The offer is posted.');
    }
    
public function edit($id)
{
    $offer = Offer::findOrFail($id);
    return view('pages.editOffer', compact('offer'));
}

public function update(Request $request, $id)
{
  
    $request->validate([
        'company_name' => 'required|string|max:255',
        'location' => 'required|string|max:255',
        'phone_number' => 'nullable|string|max:20',
        'website_url' => 'nullable|url',
        'title' => 'required|string|max:255',
        'description' => 'required|string',
        'company_logo' => 'nullable|image|mimes:png,jpg,jpeg|max:2048'
    ]);

    $offer = Offer::findOrFail($id);

    if ($request->hasFile('company_logo')) {
        $path = $request->file('company_logo')->store('logos', 'public');
        $offer->company_logo = $path;
    }

    $offer->update($request->only([
        'company_name',
        'location',
        'phone_number',
        'website_url',
        'title',
        'description'
    ]));

    return redirect()->route('pages.offers')->with('success', 'Offer updated successfully!');
}
public function destroy($id)
{
    $offer = Offer::where('user_id', auth()->id())->findOrFail($id);

    $offer->delete();

    return redirect()
        ->route('pages.offers')
        ->with('success', 'Offer deleted successfully.');
}
protected function getOffersForUser(string $query = '')
{
    return Offer::where('user_id', auth()->id())
        ->when($query !== '', function ($q) use ($query) {
            $q->where(function ($q2) use ($query) {
                $q2->where('title', 'LIKE', "%{$query}%")
                   ->orWhere('company_name', 'LIKE', "%{$query}%")
                   ->orWhere('location', 'LIKE', "%{$query}%")
                   ->orWhere('description', 'LIKE', "%{$query}%");
            });
        })
        ->orderBy('created_at', 'desc')
        ->get([
            'id',
            'title',
            'company_name',
            'location',
            'description',
            'phone_number',
            'website_url',
            'company_logo',
            'created_at',
        ])
        ->transform(function ($offer) {
            $offer->created_at_formatted = $offer->created_at->format('d F Y');
            return $offer;
        });
}


    public function index(Request $request)
    {
        $query = $request->input('search', '');
        $offers = $this->getOffersForUser($query);

        return view('pages.offers', compact('offers'));
    }

    

    public function search(Request $request)
    {
        $query = $request->input('search', '');
        $offers = $this->getOffersForUser($query);

        return response()->json($offers);
    }
// Method to get all offers (for Borrower Dashboard)
protected function getAllOffers(string $query = '')
{
    return Offer::when($query !== '', function ($q) use ($query) {
            $q->where(function ($q2) use ($query) {
                $q2->where('title', 'LIKE', "%{$query}%")
                   ->orWhere('company_name', 'LIKE', "%{$query}%")
                   ->orWhere('location', 'LIKE', "%{$query}%")
                   ->orWhere('description', 'LIKE', "%{$query}%");
            });
        })
        ->with('user:id,email')
        ->orderBy('created_at', 'desc')
        ->get([
            'id',
            'title',
            'company_name',
            'location',
            'description',
            'phone_number',
            'website_url',
            'company_logo',
            'created_at',
            'user_id'
        ])
        ->transform(function ($offer) {
            $offer->created_at_formatted = $offer->created_at->format('d F Y');
            return $offer;
        });
}

// Controller method for Borrower Dashboard
public function borrowerOffersShow(Request $request)
{
    $query = $request->input('search', '');
    $offers = $this->getAllOffers($query);

    return view('pages.BorrowerDashboard', compact('offers'));
}

    public function Borrowersearch(Request $request)
    {
        $query = $request->input('search', '');
        $offers = $this->getAllOffers($query);

        return response()->json($offers);
    }



}

