@php
    // Redirect langsung ke tab pengaturan alat & firmware di Admin Dashboard
    header("Location: " . route('admin.dashboard') . "?tab=pengaturan#firmware-section");
    exit();
@endphp
