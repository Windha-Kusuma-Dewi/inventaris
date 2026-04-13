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

        <div class="card border-0 shadow-sm p-4 mb-5 mt-4" style="border-radius: 12px;">
            <div class="d-flex justify-content-between align-items-start mb-4">
                <div>
                    <h4 class="fw-bold text-dark mb-1">Items Table</h4>
                </div>
            </div>
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th width="50">No</th>
                        <th scope="col">Category</th>
                        <th scope="col">Name</th    >
                        <th scope="col">Total</th>
                        <th scope="col">Available</th>
                        <th scope="col">Lending Total</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($items as $item)
                        <tr>
                            <th scope="row">{{ $loop->iteration }}</th>
                            <td>{{ $item->category->name }}</td>
                            <td>{{ $item->name }}</td>
                            <td>{{ $item->stock }}</td>
                            <td>{{ $item->available }}</td>
                            <td>{{ $item->lending_total }}</td>
                        </tr>
                    @empty

                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection