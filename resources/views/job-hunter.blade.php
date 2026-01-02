<!doctype html>
<html>
<head>
    <title>AI Job Hunter</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">
<div class="max-w-4xl mx-auto bg-white p-6 rounded shadow">

<h1 class="text-3xl font-bold mb-6 text-center">AI Job Hunter</h1>




<form method="POST" action="/generate" class="space-y-4">
    @csrf

    <select name="language" class="border p-2 rounded">
    <option value="English" @if(old('language')=='English') selected @endif>English</option>
    <option value="Azerbaijani" @if(old('language')=='Azerbaijani') selected @endif>Azərbaycan dili</option>
    <option value="Russian" @if(old('language')=='Russian') selected @endif>Русский</option>
</select>
    <textarea name="job" placeholder="Job description"
        class="w-full h-32 border p-2 rounded">@if(old('job')){{ old('job') }}@endif</textarea>

    <textarea name="cv" placeholder="Your CV / skills"
        class="w-full h-32 border p-2 rounded">@if(old('cv')){{ old('cv') }}@endif</textarea>

    <button class="bg-black text-white px-6 py-2 rounded hover:bg-gray-800 transition">Generate</button>
</form>

@if(session('result'))
<hr class="my-6 border-gray-300">
<div class="space-y-4">

    <!-- AI Result Display -->
    <div class="bg-gray-50 p-4 rounded shadow-sm">
        <pre id="resultText" class="whitespace-pre-wrap text-sm">{{ session('result') }}</pre>
    </div>

    <!-- Copy + PDF Buttons -->
    <div class="flex gap-4">
        <button onclick="copyText()" type="button"
            class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600 transition">
            Copy
        </button>

        <form method="POST" action="/generate-pdf" class="inline">
    @csrf
    <input type="hidden" name="result" value="{{ session('result') }}">
    <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded mt-2">Download PDF</button>
</form>
    </div>
</div>

<script>
function copyText() {
    const text = document.getElementById('resultText').innerText;
    navigator.clipboard.writeText(text).then(() => {
        alert('Copied to clipboard!');
    });
}
</script>
@endif

</div>
</body>
</html>
