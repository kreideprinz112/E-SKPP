@extends('layouts.app')

@section('content')
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Tambah Data SKPP</h1>
    </div>
    
    <div class="row">
        <div class="col">
            <form action="/resident" method="post">
                @csrf
                @method('post')
                <div class="card">
                    <div class="card-body">
                        <div class="form-group mb-3">
                            <label for="nip">NIP</label>
                            <input type="text" inputmode="numeric" name="nip" id="nip" class="form-control @error('nip') is-invalid @enderror" value="{{ old('nip') }}">
                                @error('nip')
                                    <span class="invalid-feedback">
                                        {{ $message }}
                                    </span>
                                @enderror
                        </div>
                        
                        <div class="form-group mb-3">
                            <label for="nama">Nama Lengkap</label>
                            <input type="text" inputmode="text" name="nama" id="nama" class="form-control @error('nama') is-invalid @enderror" value="{{ old('nama') }}">
                                @error('nama')
                                    <span class="invalid-feedback">
                                        {{ $message }}
                                    </span>
                                @enderror
                        </div>
    
                        <div class="form-group mb-3">
                            <label for="jabatan">Jabatan</label>
                            <input type="text" name="jabatan" id="jabatan" class="form-control @error('jabatan') is-invalid @enderror" value="{{ old('jabatan') }}">
                                @error('jabatan')
                                    <span class="invalid-feedback">
                                        {{ $message }}
                                    </span>
                                @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="unit_kerja">Unit Kerja</label>
                            <input type="text" name="unit_kerja" id="unit_kerja" class="form-control @error('unit_kerja') is-invalid @enderror" value="{{ old('unit_kerja') }}">
                                @error('unit_kerja')
                                    <span class="invalid-feedback">
                                        {{ $message }}
                                    </span>
                                @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="nomor_skpp">No SKPP</label>
                            <input type="text" inputmode="numeric" name="nomor_skpp" id="nomor_skpp" class="form-control @error('nomor_skpp') is-invalid @enderror" value="{{ old('nomor_skpp') }}">
                                @error('nomor_skpp')
                                    <span class="invalid-feedback">
                                        {{ $message }}
                                    </span>
                                @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="tanggal_terbit">Tanggal Terbit</label>
                            <input type="date" name="tanggal_terbit" id="tanggal_terbit" class="form-control @error('tanggal_terbit') is-invalid @enderror" value="{{ old('tanggal_terbit') }}">
                                @error('tanggal terbit')
                                    <span class="invalid-feedback">
                                        {{ $message }}
                                    </span>
                                @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="kategori">kategori</label>
                            <input type="text" name="kategori" id="kategori" class="form-control @error('kategori') is-invalid @enderror" value="{{ old('kategori') }}">
                                @error('kategori')
                                    <span class="invalid-feedback">
                                        {{ $message }}
                                    </span>
                                @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="status">Status</label>
                            <select name="status" id="status" class="form-control @error('status') is-invalid @enderror" value="{{ old('status') }}">
                                @error('status')
                                    <span class="invalid-feedback">
                                        {{ $message }}
                                    </span>
                                @enderror
                                <option value="aktif">Aktif</option>
                                <option value="pindah">Pindah</option>
                                <option value="meninggal_dunia">Meniggal Dunia</option>
                            </select>
                        </div>
                    </div>
                    <div class="card-footer">
                        <div class="d-flex justify-content-end" style="gap: 10px">
                            <a href="/resident" class="btn btn-outline-secondary">
                                Kembali
                            </a>
                            <button type="submit" class="btn btn-primary">
                                Simpan
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection