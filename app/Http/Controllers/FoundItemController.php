<?php

namespace App\Http\Controllers;

use App\Models\ForReview;
use App\Models\FoundItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FoundItemController extends Controller
{
    /**
     * Show user dashboard with only unclaimed items
     */
    public function dashboard()
    {
        $items = FoundItem::whereNotNull('date_approved')
            ->whereNull('date_claimed') // Only show unclaimed items
            ->orderBy('date_approved', 'desc')
            ->get();

        return view('dashboard', compact('items'));
    }

    public function getApprovedItems()
    {
        // Only show unclaimed items
        $items = FoundItem::whereNotNull('date_approved')
            ->whereNull('date_claimed') // Add this filter
            ->orderBy('date_approved', 'desc')
            ->get();

        $html = '';
        
        if ($items->count() > 0) {
            foreach ($items as $item) {
                $html .= '<div class="col-md-4">';
                $html .= '  <div class="card card-custom shadow-sm">';
                
                // Header (reporter + date)
                $html .= '    <div class="d-flex align-items-center p-3">';
                $html .= '      <img src="' . asset('assets/catprofileimage.png') . '" class="rounded-circle me-2" alt="User" width="40" height="40">';
                $html .= '      <div>';
                $html .= '        <div class="fw-semibold">' . e($item->student_name) . '</div>';
                $html .= '        <div class="text-muted small">' . e($item->date_found->format('Y-m-d')) . '</div>';
                $html .= '      </div>';
                $html .= '    </div>';
                
                // Item photo
                $html .= '<img src="' . e($item->photo_url) . '" class="card-img-top" alt="Item Image" style="height:150px; object-fit:cover;">';
                
                // Body (item details)
                $html .= '    <div class="card-body">';
                $html .= '      <h5 class="card-title">' . e($item->item_name) . '</h5>';
                $html .= '      <p class="mb-1"><strong>Contact:</strong> ' . e($item->contact_details) . '</p>';
                $html .= '      <p>' . e($item->description) . '</p>';
                $html .= '    </div>';
                
                $html .= '  </div>';
                $html .= '</div>';
            }
        } else {
            $html = "<p class='text-center'>No items reported yet.</p>";
        }
        
        return $html;
    }

    public function create()
    {
        return view('report_found_item');
    }

    public function store(Request $request)
    {
        // Validate the request
        $validated = $request->validate([
            'student_name' => 'required|string|max:255',
            'item_name' => 'required|string|max:255',
            'contact_details' => 'required|string|max:255',
            'date_found' => 'required|date|before_or_equal:today',
            'description' => 'required|string',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        // Additional validation for contact details
        $contact = $request->contact_details;
        $emailPattern = '/^[^\s@]+@[^\s@]+\.[^\s@]+$/';
        $phonePattern = '/^[0-9]{7,15}$/';
        
        if (!preg_match($emailPattern, $contact) && !preg_match($phonePattern, $contact)) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['contact_details' => 'Please enter a valid email or phone number (7-15 digits).']);
        }

        // Handle photo upload
        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('uploads', 'public');
        }

        // Create the record
        ForReview::create([
            'student_name' => $validated['student_name'],
            'item_name' => $validated['item_name'],
            'contact_details' => $validated['contact_details'],
            'date_found' => $validated['date_found'],
            'description' => $validated['description'],
            'photo' => $photoPath,
            'status' => 'pending'
        ]);

        return redirect()->route('dashboard')
            ->with('success', 'Item report submitted for review!');
    }
}