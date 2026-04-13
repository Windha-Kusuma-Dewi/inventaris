@extends('layouts.app')

@section('content')
    <div class="main-content">
        <div class="info-card mb-4 info-card shadow ">
            <div class="text-secondary">Check menu in sidebar</div>

            <div class="dropdown">
                <div class="user-profile-dropdown dropdown-toggle" data-bs-toggle="dropdown">
                    <i class="bi bi-person-circle fs-2 text-dark"></i>
                    <span class="text-dark fw-bold">{{ Auth::user()->name }}</span>
                </div>
                <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                    <li>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="dropdown-item">
                                <i class="bi bi-box-arrow-right"></i> Logout
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>

        <div class="container mt-4">
            <div class="card border-0 shadow-sm p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h4 class="mb-0 fw-bold">Lending Table</h4>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="{{ route('staff.lendings.export.csv') }}" class="btn btn-primary">Export Excel</a>
                        <a href="#" class="btn btn-success d-flex align-items-center gap-2" data-bs-toggle="modal"
                            data-bs-target="#addLendingModal">
                            <i class="bi bi-file-earmark-plus-fill"></i> Add
                        </a>
                    </div>
                </div>

                @if (session('error'))
                    <div class="alert alert-danger">
                        {{ session('error') }}
                    </div>
                @endif

                @if (session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Item</th>
                                <th>Total</th>
                                <th>Name</th>
                                <th>Ket.</th>
                                <th>Date</th>
                                <th>Returned</th>
                                <th>Edited By</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($lendings as $lending)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $lending->item->name }}</td>
                                    <td>{{ $lending->total }}</td>
                                    <td>{{ $lending->name }}</td>
                                    <td>{{ $lending->keterangan }}</td>
                                    <td>{{ $lending->created_at->format('d M, Y') }}</td>
                                    <td>
                                        @if ($lending->returned_at)
                                            <span class="badge bg-success">
                                                {{ $lending->returned_at->format('d M, Y') }}
                                            </span>
                                        @else
                                            <span class="badge-not-returned">not returned</span>
                                        @endif
                                    </td>
                                    <td>Staff</td>
                                    <td>
                                        <div class="d-flex gap-2 justify-content-center">
                                            @if (!$lending->returned_at)
                                                <form action="{{ route('staff.lendings.returned', $lending->id) }}" method="POST">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button class="btn btn-warning">Returned</button>
                                                </form>
                                            @endif
                                            <form action="{{ route('staff.lendings.destroy', $lending->id) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-danger px-4">Delete</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Modal Add Lending -->
        <div class="modal fade" id="addLendingModal" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form method="POST" action="{{ route('staff.lendings.store') }}">
                        @csrf
                        <div class="modal-header">
                            <h5 class="modal-title">Add Lending</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>

                        <div class="modal-body">
                            {{-- Name --}}
                            <div class="mb-3">
                                <label class="form-label">Name</label>
                                <input type="text" class="form-control" name="name" required>
                            </div>

                            {{-- Items container --}}
                            <div id="items-container">
                                <div class="item-group border p-3 mb-2 rounded">
                                    <div class="mb-2">
                                        <label>Item</label>
                                        <select name="items[]" class="form-control" required>
                                            <option value="">-- Select Item --</option>
                                            @foreach ($items as $item)
                                                <option value="{{ $item->id }}">{{ $item->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="mb-2">
                                        <label>Total</label>
                                        <input type="number" name="totals[]" class="form-control" required>
                                    </div>
                                    <button type="button" class="btn btn-danger btn-sm remove-item d-none">
                                        X Remove
                                    </button>
                                </div>
                            </div>

                            <button type="button" id="add-item" class="btn btn-secondary btn-sm">+ More</button>

                            <div class="mt-3">
                                <label>Keterangan</label>
                                <textarea name="keterangan" class="form-control"></textarea>
                            </div>
                        </div>

                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary">Save</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>

    <!-- Script untuk More & Remove -->
    <script>
        document.getElementById('add-item').addEventListener('click', function () {
            let container = document.getElementById('items-container');
            let newItem = `
                <div class="item-group border p-3 mb-2 rounded">
                    <div class="mb-2">
                        <label>Item</label>
                        <select name="items[]" class="form-control" required>
                            <option value="">-- Select Item --</option>
                            @foreach ($items as $item)
                                <option value="{{ $item->id }}">{{ $item->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-2">
                        <label>Total</label>
                        <input type="number" name="totals[]" class="form-control" required>
                    </div>
                    <button type="button" class="btn btn-danger btn-sm remove-item">X Remove</button>
                </div>
            `;
            container.insertAdjacentHTML('beforeend', newItem);
        });

        // Remove item
        document.addEventListener('click', function (e) {
            if (e.target.classList.contains('remove-item')) {
                e.target.closest('.item-group').remove();
            }
        });
    </script>
@endsection