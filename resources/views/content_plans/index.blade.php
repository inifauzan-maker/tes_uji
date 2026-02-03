@extends('layouts.app')

@section('content')
    <div class="card">
        <div class="actions" style="justify-content: space-between; align-items: center;">
            <div>
                <h1 class="section-title">Rencana Konten</h1>
                <p class="subtle">Pantau semua rencana konten, status, dan jadwal publikasi.</p>
            </div>
            <a class="btn btn-primary" href="{{ route('content-plans.create') }}">Tambah Rencana</a>
        </div>
    </div>

    <div class="card">
        @php
            $statusColors = [
                'Ide' => 'blue',
                'Proses Produksi' => 'yellow',
                'Review Admin' => 'red',
                'Siap Posting' => 'blue',
                'Sudah Posting' => 'blue',
            ];
        @endphp

        @if ($contentPlans->isEmpty())
            <p class="subtle">Belum ada rencana konten. Tambahkan rencana pertama Anda.</p>
        @else
            <table class="table">
                <thead>
                    <tr>
                        <th>Judul</th>
                        <th>Platform</th>
                        <th>Tanggal Posting</th>
                        <th>Status</th>
                        <th>Tim</th>
                        <th>Creator</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($contentPlans as $plan)
                        <tr>
                            <td>{{ $plan->title }}</td>
                            <td>{{ $plan->platform }}</td>
                            <td>{{ \Illuminate\Support\Carbon::parse($plan->planned_posting_date)->format('d M Y') }}</td>
                            <td>
                                <span class="badge {{ $statusColors[$plan->status] ?? 'blue' }}">
                                    {{ $plan->status }}
                                </span>
                            </td>
                            <td>{{ $plan->team_id }}</td>
                            <td>{{ $plan->user_id }}</td>
                            <td>
                                <div class="actions">
                                    <a class="btn btn-secondary" href="{{ route('content-plans.edit', $plan) }}">Edit</a>
                                    <form action="{{ route('content-plans.destroy', $plan) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-danger" type="submit" onclick="return confirm('Hapus rencana ini?')">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
@endsection
