<?php

namespace App\Http\Controllers;

use App\Models\ForReview;
use App\Models\FoundItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use App\Models\User;

class AdminController extends Controller
{
    /**
     * Show admin dashboard
     */
    public function dashboard()
    {
        $items = FoundItem::whereNotNull('date_approved')
            ->whereNull('date_claimed') // Only show unclaimed items
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.dashboard', compact('items'));
    }

    /**
     * Show items pending review
     */
    public function review()
    {
        return view('admin.review');
    }

    /**
     * Get items for review (AJAX)
     */
    public function getItemsForReview()
    {
        $items = ForReview::orderBy('created_at', 'desc')->get();

        $html = '';
        
        if ($items->count() > 0) {
            foreach ($items as $item) {
                $html .= '<div class="col-md-4">';
                $html .= '  <div class="card card-custom h-100 shadow-sm">';

                // Handle image path
                $imgPath = !empty($item->photo) && Storage::disk('public')->exists($item->photo)
                    ? Storage::url($item->photo)
                    : asset('assets/placeholder.png');

                $html .= '<img src="'.e($imgPath).'" class="card-img-top" alt="Item Image" style="height:150px; object-fit:cover;">';

                // Card body
                $html .= '    <div class="card-body">';
                $html .= '      <h5 class="card-title">'.e($item->student_name).'</h5>';
                $html .= '      <h6 class="card-subtitle mb-2 text-muted">'.e($item->item_name).'</h6>';
                $html .= '      <p class="card-text">'.e($item->description).'</p>';
                $html .= '      <p class="card-text"><strong>Contact:</strong> '.e($item->contact_details).'</p>';
                $html .= '      <p class="text-muted small">'.e($item->date_found->format('Y-m-d')).'</p>';
                $html .= '    </div>';

                // Approve/Reject buttons
                $html .= '    <div class="card-footer d-flex justify-content-between">';
                $html .= '      <form method="POST" action="'.route('admin.approve-item').'">';
                $html .= '        '.csrf_field().'';
                $html .= '        <input type="hidden" name="id" value="'.$item->id.'">';
                $html .= '        <button type="submit" class="btn btn-success btn-sm">Approve</button>';
                $html .= '      </form>';
                $html .= '      <form method="POST" action="'.route('admin.reject-item').'">';
                $html .= '        '.csrf_field().'';
                $html .= '        <input type="hidden" name="id" value="'.$item->id.'">';
                $html .= '        <button type="submit" class="btn btn-danger btn-sm">Reject</button>';
                $html .= '      </form>';
                $html .= '    </div>';

                $html .= '  </div>';
                $html .= '</div>';
            }
        } else {
            $html = '<div class="col-12">';
            $html .= '<p class="text-center">No items pending review.</p>';
            $html .= '</div>';
        }
        
        return $html;
    }

    /**
     * Approve an item
     */
    public function approveItem(Request $request)
    {
        $request->validate([
            'id' => 'required|integer|exists:for_review,id'
        ]);

        DB::transaction(function () use ($request) {
            $item = ForReview::findOrFail($request->id);

            // Move to found_items - use the exact same photo path
            FoundItem::create([
                'student_name' => $item->student_name,
                'item_name' => $item->item_name,
                'contact_details' => $item->contact_details,
                'date_found' => $item->date_found,
                'description' => $item->description,
                'photo' => $item->photo,
                'date_approved' => now()
            ]);

            // Delete from for_review
            $item->delete();
        });

        return redirect()->route('admin.review')
            ->with('success', 'Item approved successfully!');
    }

    /**
     * Reject an item
     */
    public function rejectItem(Request $request)
    {
        $request->validate([
            'id' => 'required|integer|exists:for_review,id'
        ]);

        $item = ForReview::findOrFail($request->id);
        $item->delete();

        return redirect()->route('admin.review')
            ->with('success', 'Item rejected successfully!');
    }

    /**
     * Get approved items for admin dashboard (AJAX)
     */
    public function getApprovedItemsForAdmin()
    {
        $items = FoundItem::whereNotNull('date_approved')
            ->whereNull('date_claimed') // Only show unclaimed items
            ->orderBy('created_at', 'desc')
            ->get();

        $html = '';
        
        if ($items->count() > 0) {
            foreach ($items as $item) {
                $html .= '<div class="col-md-4">';
                $html .= '  <div class="card card-custom shadow-sm mb-4 position-relative" data-id="'.$item->id.'">';
                
                // Checkbox for edit mode
                $html .= '    <input type="checkbox" class="form-check-input card-select" ';
                $html .= '           onchange="updateSelection('.$item->id.', this.checked)">';

                // Header info
                $html .= '    <div class="d-flex align-items-center p-3">';
                $html .= '      <img src="' . asset('assets/catprofileimage.png') . '" class="rounded-circle me-2" alt="User" width="40" height="40">';
                $html .= '      <div>';
                $html .= '        <div class="fw-semibold">'.e($item->student_name).'</div>';
                $html .= '        <div class="text-muted small">'.e($item->date_found->format('Y-m-d')).'</div>';
                $html .= '      </div>';
                $html .= '    </div>';

                // Item image
                $html .= '    <img src="'.e($item->photo_url).'" class="card-img-top" alt="Item Image" style="height:150px; object-fit:cover;">';

                // Body
                $html .= '    <div class="card-body">';
                $html .= '      <h5 class="card-title">'.e($item->item_name).'</h5>';
                $html .= '      <p class="mb-1"><strong>Contact:</strong> '.e($item->contact_details).'</p>';
                $html .= '      <p>'.e($item->description).'</p>';
                $html .= '      <small class="text-muted">Approved: '.e($item->date_approved->format('M j, Y g:i A')).'</small>';
                $html .= '    </div>';

                $html .= '  </div>';
                $html .= '</div>';
            }
        } else {
            $html = "<p class='text-center'>No approved items yet.</p>";
        }
        
        return $html;
    }

    /**
     * Mark multiple items as claimed (bulk archive)
     */
    public function markAsClaimed(Request $request)
    {
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'integer|exists:found_items,id'
        ]);

        FoundItem::whereIn('id', $request->ids)->update([
            'date_claimed' => now()
        ]);

        return response()->json(['success' => true]);
    }

    /**
     * Mark single item as claimed
     */
    public function claimItems(Request $request)
    {
        $request->validate([
            'selected_ids' => 'required|array',
            'selected_ids.*' => 'integer|exists:found_items,id'
        ]);

        FoundItem::whereIn('id', $request->selected_ids)->update([
            'date_claimed' => now()
        ]);

        return redirect()->route('admin.dashboard')
            ->with('success', 'Selected items marked as claimed successfully!');
    }
    
    public function userManagement()
    {
        $users = User::all();
        return view('admin.user-management', compact('users'));
    }

   public function blockUser($id)
{
    $user = User::findOrFail($id);
    $user->is_blocked = true;
    $user->save();

    return back()->with('success', 'User has been blocked.');
}

public function unblockUser($id)
{
    $user = User::findOrFail($id);
    $user->is_blocked = false;
    $user->save();

    return back()->with('success', 'User has been unblocked.');
}


}