<?php

namespace App\Livewire\Client;

use App\Models\Booking;
use App\Services\GoogleDriveService;
use Livewire\Component;
use Livewire\Attributes\Layout;

#[Layout('components.layouts.app')]
class PhotoSelection extends Component
{
    public Booking $booking;
    public $files = [];
    public $selectedFiles = [];
    public $loading = true;
    public $limit = 0;
    public $errorMessage = '';

    public function mount($id)
    {
        $this->booking = Booking::with('packages')->where('user_id', auth()->id())->findOrFail($id);
        
        if (!$this->booking->gdrive_folder_id) {
            $this->errorMessage = 'Admin belum memasukkan link Google Drive untuk pesanan ini.';
            $this->loading = false;
            return;
        }

        if ($this->booking->selection_status == 'completed') {
            $this->errorMessage = 'Anda sudah menyelesaikan pemilihan foto untuk pesanan ini.';
            $this->loading = false;
            return;
        }

        if ($this->booking->selection_status != 'selecting') {
            $this->booking->update(['selection_status' => 'selecting']);
        }

        // Limit = limit of the first package (assuming one primary package)
        $this->limit = $this->booking->packages->first()->edited_photo_limit ?? 0;

        $this->loadFiles();
    }

    public function loadFiles()
    {
        try {
            $service = app(GoogleDriveService::class);
            $this->files = $service->getFilesInFolder($this->booking->gdrive_folder_id);
            $this->loading = false;
        } catch (\Exception $e) {
            $this->errorMessage = $e->getMessage();
            $this->loading = false;
        }
    }

    public function toggleSelection($fileId)
    {
        if (in_array($fileId, $this->selectedFiles)) {
            $this->selectedFiles = array_diff($this->selectedFiles, [$fileId]);
        } else {
            if (count($this->selectedFiles) >= $this->limit && $this->limit > 0) {
                $this->addError('limit', 'Anda telah mencapai batas maksimal pemilihan foto (' . $this->limit . ' foto).');
                return;
            }
            $this->selectedFiles[] = $fileId;
        }
    }

    public function saveSelection()
    {
        if (count($this->selectedFiles) == 0) {
            $this->addError('limit', 'Pilih minimal 1 foto.');
            return;
        }

        $this->loading = true;

        try {
            $service = app(GoogleDriveService::class);
            
            // Create target folder
            $folderName = '[SELECTED] - ' . auth()->user()->name . ' (' . now()->format('Y-m-d') . ')';
            $newFolderId = $service->createFolder($folderName, $this->booking->gdrive_folder_id);

            // Create shortcuts instead of copying to bypass Service Account quota limit (0 bytes)
            foreach ($this->selectedFiles as $fileId) {
                $fileName = 'Shortcut'; // Fallback
                foreach ($this->files as $f) {
                    if ($f['id'] == $fileId) {
                        $fileName = $f['name'];
                        break;
                    }
                }
                $service->createShortcut($fileId, $fileName, $newFolderId);
            }

            // Update booking
            $this->booking->update([
                'gdrive_selected_folder_id' => $newFolderId,
                'selection_status' => 'completed',
                'selected_file_ids' => $this->selectedFiles
            ]);

            session()->flash('message', 'Pemilihan foto berhasil disimpan! Kami akan segera memproses foto pilihan Anda.');
            return redirect()->route('dashboard');

        } catch (\Exception $e) {
            $this->errorMessage = $e->getMessage();
            $this->loading = false;
        }
    }

    public function render()
    {
        return view('livewire.client.photo-selection');
    }
}
