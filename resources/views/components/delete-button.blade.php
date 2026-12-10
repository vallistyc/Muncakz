@props(['action', 'label' => 'Hapus', 'confirm' => 'Apakah Anda yakin ingin menghapus data ini?'])

<form method="POST" action="{{ $action }}"
      onsubmit="return confirm('{{ $confirm }}')">
    @csrf
    @method('DELETE')
    <button type="submit"
            class="text-sm text-red-600 hover:underline font-medium">
        {{ $label }}
    </button>
</form>
