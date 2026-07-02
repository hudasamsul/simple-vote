@extends('layouts.admin')

@section('content')
    <div class="flex justify-between items-center mb-6">

        <h1 class="text-3xl font-bold">
            Election
        </h1>

        <a href="{{ route('admin.elections.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded">
            + Tambah Election
        </a>

    </div>

    <table class="w-full bg-white shadow rounded">

        <thead class="bg-gray-100">

            <tr>
                <th class="p-3 text-left">No</th>
                <th class="p-3 text-left">Judul</th>
                <th class="p-3 text-left">Tanggal Mulai</th>
                <th class="p-3 text-left">Tanggal Selesai</th>
                <th class="p-3 text-center">Status</th>
                <th class="p-3 text-center">Aksi</th>
            </tr>

        </thead>

        <tbody>

            @forelse($elections as $index => $election)
                <tr class="border-t">

                    <td class="p-3">
                        {{ $elections->firstItem() + $index }}
                    </td>

                    <td class="p-3">
                        {{ $election->title }}
                    </td>

                    <td class="p-3">
                        {{ $election->start_date->format('d M Y') }}
                    </td>

                    <td class="p-3">
                        {{ $election->end_date->format('d M Y') }}
                    </td>

                    <td class="p-3 text-center">

                        @if ($election->is_active)
                            <span class="rounded bg-green-100 px-3 py-1 text-green-700">
                                Aktif
                            </span>
                        @else
                            <form action="{{ route('admin.elections.activate', $election) }}" method="POST">

                                @csrf
                                @method('PATCH')

                                <button type="submit" class="rounded bg-blue-600 px-3 py-1 text-white">

                                    Aktifkan

                                </button>

                            </form>
                        @endif

                    </td>

                    <td class="p-3 text-center">

                        <div class="flex justify-center gap-2">

                            <a href="{{ route('admin.elections.edit', $election) }}"
                                class="rounded bg-yellow-500 px-3 py-2 text-white">
                                Edit
                            </a>

                            <form action="{{ route('admin.elections.destroy', $election) }}" method="POST"
                                onsubmit="return confirm('Yakin ingin menghapus election ini?')">

                                @csrf
                                @method('DELETE')

                                <button type="submit" class="rounded bg-red-600 px-3 py-2 text-white">

                                    Hapus

                                </button>

                            </form>

                        </div>

                    </td>

                </tr>

            @empty

                <tr>

                    <td colspan="6" class="text-center p-6">

                        Belum ada data Election.

                    </td>

                </tr>
            @endforelse

        </tbody>

    </table>

    <div class="mt-5">
        {{ $elections->links() }}
    </div>
@endsection
