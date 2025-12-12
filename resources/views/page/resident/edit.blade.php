@extends('layouts.app')

@section('content')
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Ubah Data SKPP</h1>
    </div>
    
    <div class="row">
        <div class="col">
            <form action="/resident/{{ $resident->id }}" method="post">
                @csrf
                @method('put')

                <div class="card">
                    <div class="card-body">

                        <div class="form-group mb-3">
                            <label for="nip">NIP</label>
                            <input type="text" inputmode="numeric" name="nip" id="nip"
                                class="form-control @error('nip') is-invalid @enderror"
                                value="{{ old('nip', $resident->nip) }}">
                            @error('nip')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="nama">Nama Lengkap</label>
                            <input type="text" name="nama" id="nama"
                                class="form-control @error('nama') is-invalid @enderror"
                                value="{{ old('nama', $resident->nama) }}">
                            @error('nama')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="jabatan">Jabatan</label>
                            <input type="text" name="jabatan" id="jabatan"
                                class="form-control @error('jabatan') is-invalid @enderror"
                                value="{{ old('jabatan', $resident->jabatan) }}">
                            @error('jabatan')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="unit_kerja">Unit Kerja</label>
                            <input type="text" name="unit_kerja" id="unit_kerja"
                                class="form-control @error('unit_kerja') is-invalid @enderror"
                                value="{{ old('unit_kerja', $resident->unit_kerja) }}">
                            @error('unit_kerja')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="nomor_skpp">No SKPP</label>
                            <input type="text" inputmode="numeric" name="nomor_skpp" id="nomor_skpp"
                                class="form-control @error('nomor_skpp') is-invalid @enderror"
                                value="{{ old('nomor_skpp', $resident->nomor_skpp) }}">
                            @error('nomor_skpp')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="tanggal_terbit">Tanggal Terbit</label>
                            <input type="date" name="tanggal_terbit" id="tanggal_terbit"
                                class="form-control @error('tanggal_terbit') is-invalid @enderror"
                                value="{{ old('tanggal_terbit', $resident->tanggal_terbit) }}">
                            @error('tanggal_terbit')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="kategori">Kategori</label>
                            <input type="text" name="kategori" id="kategori"
                                class="form-control @error('kategori') is-invalid @enderror"
                                value="{{ old('kategori', $resident->kategori) }}">
                            @error('kategori')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="status">Status</label>
                            <select name="status" id="status"
                                class="form-control @error('status') is-invalid @enderror">

                                <option value="aktif" {{ old('status', $resident->status) == 'aktif' ? 'selected' : '' }}>
                                    Aktif
                                </option>
                                <option value="pindah" {{ old('status', $resident->status) == 'pindah' ? 'selected' : '' }}>
                                    Pindah
                                </option>
                                <option value="meninggal_dunia" {{ old('status', $resident->status) == 'meninggal_dunia' ? 'selected' : '' }}>
                                    Meninggal Dunia
                                </option>

                            </select>

                            @error('status')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                    </div>

                    <div class="card-footer">
                        <div class="d-flex justify-content-end" style="gap: 10px">
                            <a href="/resident" class="btn btn-outline-secondary">Kembali</a>
                            <button type="submit" class="btn btn-warning">Simpan Perubahan</button>
                        </div>
                    </div>

                </div>
            </form>
        </div>
    </div>
@endsection
