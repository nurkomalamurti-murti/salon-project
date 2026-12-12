@if ($errors->any())
    <div class="alert alert-danger rounded-3 border-0 shadow-sm">
        <div class="fw-semibold mb-1">
            <i class="bi bi-exclamation-circle me-1"></i>Periksa kembali isian formulir berikut:
        </div>
        <ul class="mb-0 ps-3 small">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="row g-3">
    <div class="col-md-6">
        <label for="nama" class="form-label fw-semibold">
            Nama Lengkap <span class="text-danger">*</span>
        </label>
        <input
            type="text"
            id="nama"
            name="nama"
            maxlength="100"
            class="form-control @error('nama') is-invalid @enderror"
            value="{{ old('nama', $pelanggan->nama ?? '') }}"
            placeholder="Contoh: Siti Aisyah"
            required
        >
        @error('nama')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="jenis_kelamin" class="form-label fw-semibold">
            Jenis Kelamin <span class="text-danger">*</span>
        </label>
        <select
            id="jenis_kelamin"
            name="jenis_kelamin"
            class="form-select @error('jenis_kelamin') is-invalid @enderror"
            required
        >
            <option value="" disabled {{ old('jenis_kelamin', $pelanggan->jenis_kelamin ?? '') === '' ? 'selected' : '' }}>
                -- Pilih Jenis Kelamin --
            </option>
            <option value="Perempuan" {{ old('jenis_kelamin', $pelanggan->jenis_kelamin ?? '') === 'Perempuan' ? 'selected' : '' }}>
                Perempuan
            </option>
            <option value="Laki-laki" {{ old('jenis_kelamin', $pelanggan->jenis_kelamin ?? '') === 'Laki-laki' ? 'selected' : '' }}>
                Laki-laki
            </option>
        </select>
        @error('jenis_kelamin')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="no_hp" class="form-label fw-semibold">
            Nomor HP <span class="text-danger">*</span>
        </label>
        <input
            type="tel"
            id="no_hp"
            name="no_hp"
            maxlength="20"
            class="form-control @error('no_hp') is-invalid @enderror"
            value="{{ old('no_hp', $pelanggan->no_hp ?? '') }}"
            placeholder="Contoh: 081234567890"
            required
        >
        @error('no_hp')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="tanggal_daftar" class="form-label fw-semibold">
            Tanggal Daftar <span class="text-danger">*</span>
        </label>
        <input
            type="date"
            id="tanggal_daftar"
            name="tanggal_daftar"
            class="form-control @error('tanggal_daftar') is-invalid @enderror"
            value="{{ old('tanggal_daftar', isset($pelanggan) && $pelanggan->tanggal_daftar ? $pelanggan->tanggal_daftar->format('Y-m-d') : date('Y-m-d')) }}"
            required
        >
        @error('tanggal_daftar')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12">
        <label for="layanan" class="form-label fw-semibold">
            Layanan Salon <span class="text-danger">*</span>
        </label>
        <input
            type="text"
            id="layanan"
            name="layanan"
            list="layananOptions"
            maxlength="100"
            class="form-control @error('layanan') is-invalid @enderror"
            value="{{ old('layanan', $pelanggan->layanan ?? '') }}"
            placeholder="Pilih atau ketik layanan salon (misal: Creambath & Hair Spa)"
            required
        >
        <datalist id="layananOptions">
            @foreach ($layananOptions as $opsi)
                <option value="{{ $opsi }}"></option>
            @endforeach
        </datalist>
        @error('layanan')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
        <div class="form-text">Anda dapat memilih dari daftar saran atau mengetik layanan lain.</div>
    </div>

    <div class="col-12">
        <label for="alamat" class="form-label fw-semibold">
            Alamat Lengkap <span class="text-danger">*</span>
        </label>
        <textarea
            id="alamat"
            name="alamat"
            rows="3"
            class="form-control @error('alamat') is-invalid @enderror"
            placeholder="Masukkan alamat lengkap pelanggan..."
            required
        >{{ old('alamat', $pelanggan->alamat ?? '') }}</textarea>
        @error('alamat')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="d-flex flex-wrap justify-content-end gap-2 mt-4 pt-3 border-top">
    <a href="{{ route('pelanggan.index') }}" class="btn btn-light border px-4">
        <i class="bi bi-arrow-left me-1"></i>Kembali
    </a>
    <button type="submit" class="btn btn-salon px-4">
        <i class="bi bi-save me-1"></i>{{ $submitLabel }}
    </button>
</div>
