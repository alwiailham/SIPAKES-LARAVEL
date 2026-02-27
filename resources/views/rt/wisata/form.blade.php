<div class="row">

    <!-- Nama Wisata -->
    <div class="col-md-6 mb-3">
        <label for="nama_wisata" class="form-label fw-semibold">
            Nama Wisata <span class="text-danger">*</span>
        </label>
        <input type="text"
               name="nama_wisata"
               id="nama_wisata"
               class="form-control"
               placeholder="Contoh: Curug Indah"
               required>
    </div>

    <!-- Lokasi -->
    <div class="col-md-6 mb-3">
        <label for="lokasi" class="form-label fw-semibold">
            Lokasi <span class="text-danger">*</span>
        </label>
        <input type="text"
               name="lokasi"
               id="lokasi"
               class="form-control"
               placeholder="Contoh: Dusun Karang, RT 03"
               required>
    </div>

    <!-- Deskripsi -->
    <div class="col-md-12 mb-3">
        <label for="deskripsi" class="form-label fw-semibold">
            Deskripsi
        </label>
        <textarea name="deskripsi"
                  id="deskripsi"
                  rows="4"
                  class="form-control"
                  placeholder="Tuliskan deskripsi wisata..."></textarea>
    </div>

    <!-- Foto -->
    <div class="col-md-6 mb-3">
        <label for="foto" class="form-label fw-semibold">
            Foto Wisata
        </label>
        <input type="file"
               name="foto"
               id="foto"
               class="form-control"
               accept="image/*">

        <small class="text-muted">
            Format: JPG, PNG, JPEG (maks. 2MB)
        </small>

        <!-- Preview -->
        <div id="fotoPreview" class="mt-3"></div>
    </div>

</div>