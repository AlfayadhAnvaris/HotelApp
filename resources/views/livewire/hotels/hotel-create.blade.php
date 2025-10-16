<div>
    <!-- Breadcrumb -->
    <div class="page-breadcrumb mb-4">
        <div class="row">
            <div class="col-6 align-self-center">
                <h4 class="page-title fw-bold">Hotels</h4>
            </div>
        </div>
    </div>

    <!-- Main Container -->
    <div class="container px-4">
        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="card-title mb-0 fw-bold">Add New Hotel</h5>
                    <a href="" 
                       class="btn btn-outline-secondary btn-sm px-3 py-2 d-inline-flex align-items-center gap-2 rounded-3">
                        <i class="bi bi-arrow-left"></i> Back
                    </a>
                </div>

                <!-- Hotel Form -->
                <form wire:submit.prevent="create" class="row g-3">

                    <!-- Hotel Name -->
                    <div class="col-md-6">
                        <label for="name" class="form-label fw-semibold">Hotel Name</label>
                        <input type="text" wire:model="name" id="name"
                               class="form-control rounded-3 @error('name') is-invalid @enderror"
                               placeholder="Enter hotel name">
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Email -->
                    <div class="col-md-6">
                        <label for="email" class="form-label fw-semibold">Email</label>
                        <input type="email" wire:model="email" id="email"
                               class="form-control rounded-3 @error('email') is-invalid @enderror"
                               placeholder="hotel@email.com">
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Phone -->
                    <div class="col-md-6">
                        <label for="phone" class="form-label fw-semibold">Phone Number</label>
                        <input type="text" wire:model="phone" id="phone"
                               class="form-control rounded-3 @error('phone') is-invalid @enderror"
                               placeholder="+62 812 3456 7890">
                        @error('phone')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Address -->
                    <div class="col-md-6">
                        <label for="address" class="form-label fw-semibold">Address</label>
                        <input type="text" wire:model="address" id="address"
                               class="form-control rounded-3 @error('address') is-invalid @enderror"
                               placeholder="Jl. Contoh No. 123, Jakarta">
                        @error('address')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Stars -->
                    <div class="col-md-6">
                        <label for="stars" class="form-label fw-semibold">Stars</label>
                        <input type="number" wire:model="stars" id="stars"
                               step="0.1" min="0" max="5"
                               class="form-control rounded-3 @error('stars') is-invalid @enderror"
                               placeholder="e.g. 4.5">
                        @error('stars')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Check-In -->
                    <div class="col-md-6">
                        <label for="check_in_time" class="form-label fw-semibold">Check-In Time</label>
                        <input type="datetime-local" wire:model="check_in_time" id="check_in_time"
                               class="form-control rounded-3 @error('check_in_time') is-invalid @enderror">
                        @error('check_in_time')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Check-Out -->
                    <div class="col-md-6">
                        <label for="check_out_time" class="form-label fw-semibold">Check-Out Time</label>
                        <input type="datetime-local" wire:model="check_out_time" id="check_out_time"
                               class="form-control rounded-3 @error('check_out_time') is-invalid @enderror">
                        @error('check_out_time')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Submit -->
                    <div class="col-12 mt-4">
                        <button type="submit" class="btn btn-primary px-4 py-2 rounded-3 shadow-sm">
                            <i class="bi bi-save me-2"></i> Save Hotel
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </div>
</div>
