
@extends('admin.layout')

@section('isi')

<style>
    .pesan-title {
        color: #40566a;
        font-size: 2.5rem;
        font-weight: 800;
        margin-bottom: 25px;
    }

    .pesan-card {
        background: #fff;
        border-radius: 18px;
        padding: 25px;
        border: none;
        box-shadow: 0 5px 25px rgba(0,0,0,.04);
    }

    .pesan-table {
        width: 100%;
        min-width: 850px;
        border-collapse: collapse;
    }

    .pesan-table th {
        padding: 18px 15px;
        color: #536575;
        font-weight: 600;
        border-bottom: 1px solid #ddd;
        white-space: nowrap;
    }

    .pesan-table td {
        padding: 18px 15px;
        color: #536575;
        border-bottom: 1px solid #eee;
        vertical-align: middle;
    }

    .pesan-table tbody tr:hover {
        background: #f8fafc;
    }

    .wa-link {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        color: #20b968;
        font-weight: 600;
        text-decoration: none;
        white-space: nowrap;
    }

    .wa-link:hover {
        color: #128c4c;
    }

    .pesan-text {
        max-width: 220px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .btn-hapus {
        background: #e45b36;
        color: white;
        border: none;
        border-radius: 10px;
        padding: 9px 13px;
        cursor: pointer;
    }

    .btn-hapus:hover {
        background: #c94727;
    }

    .kosong {
        text-align: center;
        padding: 35px !important;
        color: #999 !important;
    }
</style>

<h1 class="pesan-title">Pesan masuk</h1>

<div class="card card-body pesan-card table-responsive">

    <table class="pesan-table">

        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Email</th>
                <th>No. Telepon</th>
                <th>Pesan</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>

            @forelse ($messages as $m)

            <tr>
                <td>{{ $loop->iteration }}</td>

                <td>
                    <strong>{{ $m->nama }}</strong>
                </td>

                <td>
                    {{ $m->email }}
                </td>

                <td>
                    @if($m->telepon)
                        <a
                            href="https://wa.me/{{ preg_replace('/\D/', '', $m->telepon) }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="wa-link"
                        >
                            <i class="bi bi-whatsapp"></i>
                            {{ $m->telepon }}
                        </a>
                    @else
                        <span class="text-muted">Tidak tersedia</span>
                    @endif
                </td>

                <td>
                    <div class="pesan-text" title="{{ $m->pesan }}">
                        {{ $m->pesan }}
                    </div>
                </td>

                <td>
                    <form
                        method="POST"
                        action="{{ route('admin.pesan.hapus', $m) }}"
                        onsubmit="return confirm('Apakah kamu yakin ingin menghapus pesan ini?')"
                    >
                        @csrf
                        @method('DELETE')

                        <button
                            type="submit"
                            class="btn-hapus"
                            aria-label="Hapus pesan"
                            title="Hapus pesan"
                        >
                            <i class="mdi mdi-delete"></i>
                        </button>
                    </form>
                </td>
            </tr>

            @empty

            <tr>
                <td colspan="6" class="kosong">
                    <i class="bi bi-envelope-open" style="font-size:35px;"></i>
                    <p>Belum ada pesan masuk.</p>
                </td>
            </tr>

            @endforelse

        </tbody>

    </table>

</div>

@endsection
