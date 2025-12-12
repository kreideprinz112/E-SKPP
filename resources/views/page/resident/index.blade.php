@extends('layouts.app')

@section('title','dashboard')

@section('content')
  <div class="d-sm-flex align-items-center justify-content-between mb-4">
      <h1 class="h3 mb-0 text-gray-800">DATA SKPP</h1>
        <a href="/resident/create" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
          <i class="fas fa-plus fa-sm text-white-50"></i> Tambah Data
      </a>
  </div>

  <div class="row">
    <div class="col">
        <div class="card shadow">
            <div class="card-body">
                 <table class="table table-responsive table-bordered table-hovered">
                    <thead>
                        <tr>
                            <th>NIP</th>
                            <th>Nama</th>
                            <th>Jabatan</th>
                            <th>Unit Kerja</th>
                            <th>No SKPP</th>
                            <th>Tanggal Terbit</th>
                            <th>Kategori</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    @if (count($residents) < 1)
                        <tbody>
                            <tr>
                                <td colspan="11">
                                    <p class="pt-3 text-center">Tidak ada data</p>
                                </td>
                            </tr>
                        </tbody>
                    @else
                        <tbody>
                            @foreach ( $residents as $item )
                                <tr>
                                    <td>{{ $item->nip }}</td>
                                    <td>{{ $item->nama }}</td>
                                    <td>{{ $item->jabatan }}</td>
                                    <td>{{ $item->unit_kerja }}</td>
                                    <td>{{ $item->nomor_skpp }}</td>
                                    <td>{{ $item->tanggal_terbit }}</td>
                                    <td>{{ $item->kategori }}</td>
                                    <td>{{ $item->status }}</td>
                                    <td>
                                        <div class="d-flex">
                                            <a href="/resident/{{ $item->id }}/edit" class="d-inline-block mr-2 btn btn-sm btn-warning">
                                                <i class="fas fa-pen"></i></a>
                                            <button type="button"  class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#confirmationDelete-{{ $item->id }}">
                                                <i class="fas fa-eraser"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                @include('page.resident.confirmation-delete')
                            @endforeach
                        </tbody>
                    @endif
                </table>
            </div>
           
        </div>
    </div>
  </div>
@endsection
