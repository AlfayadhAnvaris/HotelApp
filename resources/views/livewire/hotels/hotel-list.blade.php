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

                <!-- Header & Actions -->
                <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
                    <h5 class="card-title mb-0 fw-bold">Hotel List</h5>

                    <div class="d-flex gap-2 align-items-center">
                        <!-- Search Input -->
                        <div class="input-group input-group-sm">
                            <span class="input-group-text bg-white border-end-0">
                                <i class="bi bi-search"></i>
                            </span>
                            <input type="text" wire:model.live.debounce.300ms="search"
                                   class="form-control border-start-0 rounded-end-3"
                                   placeholder="Search hotels...">
                        </div>

                        <!-- Add Button -->
                        <a href="/hotels/create" 
                           class="btn btn-primary btn-sm px-3 py-2 d-inline-flex align-items-center gap-2 rounded-3 shadow-sm">
                            <i class="bi bi-plus-lg"></i> Add Hotel
                        </a>
                    </div>
                </div>

                <!-- Table -->
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Name</th>
                                <th>Address</th>
                                <th>Phone</th>
                                <th>Email</th>
                                <th>Stars</th>
                                <th>Check-In</th>
                                <th>Check-Out</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($hotels as $hotel)
                                <tr>
                                    <td>{{ $hotel->name }}</td>
                                    <td>{{ $hotel->address }}</td>
                                    <td>{{ $hotel->phone }}</td>
                                    <td>{{ $hotel->email }}</td>
                                    <td>{{ $hotel->stars }}</td>
                                    <td>{{ $hotel->check_in_time }}</td>
                                    <td>{{ $hotel->check_out_time }}</td>
                                    <td>
                                        <a href="/hotels/{{ $hotel->id }}/edit" class="btn btn-sm btn-warning">Edit</a>
                                        <button wire:click="delete({{ $hotel->id }})"
                                                wire:confirm="Are you sure to delete this data?"
                                                class="btn btn-sm btn-danger">
                                            Delete
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center text-muted py-3">
                                        No hotels found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if(method_exists($hotels, 'links'))
                    <div class="mt-3">
                        {{ $hotels->links() }}
                    </div>
                @endif

            </div>
        </div>
    </div>
</div>
