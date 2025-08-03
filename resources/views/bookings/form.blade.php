<div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
    <div>
        <label>Nama</label>
        <input type="text" name="nama" value="{{ old('nama', $booking->nama ?? '') }}" class="w-full border px-3 py-2  rounded" required>
    </div>

    <div>
        <label>Email</label>
        <input type="email" name="email" value="{{ old('email', $booking->email ?? '') }}" class="w-full border px-3 py-2  rounded" required>
    </div>

    <div>
        <label>No Handphone</label>
        <input type="text" name="nohape" value="{{ old('nohape', $booking->nohape ?? '') }}" class="w-full border px-3 py-2  rounded" required>
    </div>

    <div>
        <label>Layanan</label>
        <input type="text" name="servis" value="{{ old('servis', $booking->servis ?? '') }}" class="w-full border px-3 py-2  rounded" required>
    </div>

    <div>
        <label>Tanngal Booking</label>
        <input type="date" name="tgl_booking" value="{{ old('tgl_booking', $booking->tgl_booking ?? '') }}" class="w-full border px-3 py-2  rounded" required>
    </div>

    <div>
        <label>Waktu Booking</label>
        <input type="time" name="waktu_booking" value="{{ old('waktu_booking', $booking->waktu_booking ?? '') }}" class="w-full border px-3 py-2  rounded" required>
    </div>
</div>
<div>
    <label>Catatan</label>
    <textarea name="catatan" rows="3" class="w-full border px-3 py-2 rounded">{{ old('catatan', $booking->catatan ?? '') }}</textarea>
</div>
