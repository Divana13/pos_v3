<?php

namespace App\Livewire;

use App\Models\Staff;
use Livewire\Component;

use Livewire\WithFileUploads;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class StaffManager extends Component
{
    use WithFileUploads;
    public $full_name, $gender, $dob, $phone, $national_id, $email, $address, $emergency_contact, $emergency_tel, $salary, $is_sale, $start_date;
    public $staffId;
    public $id_image = null;
    public $showModal = false;
    
    protected $listeners = ['new-button-clicked' => 'openModal'];


    public function openModal() {
        $this->showModal = true;
    }

    public function closeModal() {
        $this->showModal = false;
    }

    public function rules()
    {
        return [
            'full_name' => 'required|string|min:4',
            'gender' => 'required|in:male,female',
            'dob' => 'nullable|date',
            'phone' => [
                'required', 'min:9',
                'regex:/^[0-9+\-()\s]+$/',
                Rule::unique('staff')->ignore($this->staffId),
            ],
            'national_id' => 'required|numeric',
            'id_image' => 'required|image',
            'email' => [
                'email', 'nullable',
                Rule::unique('staff', 'email')->ignore($this->staffId),
            ],
            'address' => 'string|required',
            'emergency_contact' => 'string|nullable',
            'emergency_tel' => [
                'nullable', 'min:9',
                'regex:/^[0-9+\-()\s]+$/',
                Rule::unique('staff')->ignore($this->staffId),
            ],
            'salary' => 'numeric',
            'is_sale' => 'boolean',
            'start_date' => 'date|required'
        ];
    }

    public function saveStaff()
    {
        $validated = $this->validate();
        
        DB::beginTransaction();
        try {
            $idImage = null;

            if ($this->id_image) {
                $idImage = $this->id_image->store('ids', 'public');
                $validated['id_image'] = $idImage;
            }
            
            Staff::create($validated);
            DB::commit();
            $this->reset();
            $this->showModal = false;
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error($e->getMessage());
            session('error', 'Staff create failed' . $e->getMessage());
            Storage::disk('public')->delete($idImage);
        }

    }

    public function render()
    {
        return view('livewire.staff-manager')->title('Staff Manager');
    }
}
