<x-dashboard-layout>

    <h2 class="text-xl font-bold mb-4">Upload CSV</h2>

    <form method="POST" action="{{ route('upload.csv') }}" enctype="multipart/form-data">
        @csrf
        <input type="file" name="csv_file">
        <button type="submit">Upload</button>
    </form>

</x-dashboard-layout>