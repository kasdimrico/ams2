<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement; 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AnnouncementController extends Controller
{
    public function index() 
    {
        $announcements = Announcement::latest()->get();
        return view('admin.popup.index', compact('announcements'));
    }

    public function store(Request $request) 
    {
        // 1. Validasi Input - Title & Message diubah jadi 'nullable'
        $request->validate([
            'title'       => 'nullable|string|max:255', // Tidak wajib
            'message'     => 'nullable|string',          // Tidak wajib
            'target_page' => 'required|string',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg|max:5120', // Max dinaikkan ke 5MB agar gambar besar aman
            'button_link' => 'nullable|url',
            'end_at'      => 'nullable|date',
        ]);

        try {
            // 2. Fitur: Otomatis matikan pop-up lain yang sedang aktif
            Announcement::where('is_active', true)->update(['is_active' => false]);

            // 3. Logika Upload Gambar
            $imagePath = null;
            if ($request->hasFile('image')) {
                $imagePath = $request->file('image')->store('popups', 'public');
            }

            // 4. Create Data
            Announcement::create([
                'title'       => $request->title,
                'message'     => $request->message,
                'target_page' => $request->target_page,
                'image'       => $imagePath,
                'button_link' => $request->button_link,
                'end_at'      => $request->end_at,
                'is_active'   => true, 
            ]);

            return back()->with('success', 'Pop-up baru berhasil diterbitkan!');
            
        } catch (\Exception $e) {
            if ($imagePath) {
                Storage::disk('public')->delete($imagePath);
            }
            return back()->withErrors(['error' => 'Gagal menyimpan: ' . $e->getMessage()]);
        }
    }

    public function destroy(Announcement $announcement) 
    {
        try {
            if ($announcement->image && Storage::disk('public')->exists($announcement->image)) {
                Storage::disk('public')->delete($announcement->image);
            }

            $announcement->delete();

            return back()->with('success', 'Pop-up berhasil dihapus!');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Gagal menghapus data: ' . $e->getMessage()]);
        }
    }
}