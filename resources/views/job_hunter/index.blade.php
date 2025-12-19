<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Job Hunter AI 🎯</title>
    @vite(['resources/css/app.css', 'resources/js/app.ts'])
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>

<body class="bg-slate-100 min-h-screen py-10">
    <div class="max-w-5xl mx-auto px-4">
        <div class="flex justify-between items-center mb-10">
            <div>
                <h1 class="text-4xl font-extrabold text-slate-900">
                    Job Hunter AI 🎯
                </h1>
                <p class="text-slate-600">
                    Track jobs & generate cover letters instantly.
                </p>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="lg:col-span-2 space-y-4">
                <h2 class="text-xl font-bold text-slate-800 mb-4">My Applications</h2>

                @if($applications->isEmpty())
                <div class="bg-white p-8 rounded-xl shadow text-center text-slate-500">
                    No jobs tracked yet. Use the form to start!
                </div>
                @else
                @foreach($applications as $app)
                <div class="bg-white p-6 rounded-xl shadow border-l-4 border-blue-500">
                    <div class="flex justify-between items-start">
                        <div>
                            <h3 class="text-xl font-bold text-slate-900">{{ $app->title }}</h3>
                            <p class="text-blue-600 font-medium">{{ $app->company_name }}</p>
                        </div>
                        <span class="text-xs text-slate-400 bg-slate-100 px-2 py-1 rounded">
                            {{ $app->created_at->diffForHumans() }}
                        </span>
                    </div>
                    <div class="mt-4">
                        <p class="text-sm text-slate-500 line-clamp-2">
                            {{ $app->job_description }}
                        </p>
                    </div>
                    <!-- BTNS STARTS -->
                    <div class="mt-4 flex gap-2">
                        <button class="text-sm bg-slate-100 text-slate-600 px-3 py-1 rounded cursor-not-allowed opacity-50">View Details</button>

                        @if($app->generated_letter)
                        <button
                            data-id="{{ $app->id }}"
                            class="view-letter-btn text-sm bg-green-100 text-green-700 px-3 py-1 rounded hover:bg-green-200 font-bold border border-green-200 flex items-center gap-1">
                            ✅ Letter Ready
                        </button>

                        <div id="letter-content-{{ $app->id }}" class="hidden">
                            {{ $app->generated_letter }}
                        </div>

                        @else
                        <button
                            data-id="{{ $app->id }}"
                            class="generate-btn text-sm bg-yellow-100 text-yellow-700 px-3 py-1 rounded hover:bg-yellow-200 font-bold border border-yellow-200 flex items-center gap-1 transition-all">
                            ✨ Generate Letter
                        </button>
                        @endif
                    </div>
                    <!-- BTNS END -->
                </div>
                @endforeach
                @endif
            </div>

            <div class="lg:col-span-1">
                <div class="bg-white p-6 rounded-xl shadow stick top-10">
                    <h3 class="text-lg font-bold text-slate-800 mb-4">Add New Opportunity</h3>

                    <form id="addJobForm" class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-slate-700">Job Title</label>
                            <input type="text" id="title" class="w-full mt-1 rounded-md border-slate-300 bg-slate-50 p-2 border" placeholder="e.g. Senior Laravel Dev" required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700">Company</label>
                            <input type="text" id="company" class="w-full mt-1 rounded-md border-slate-300 bg-slate-50 p-2 border" placeholder="e.g. Google" required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700">Job Description</label>
                            <textarea id="description" rows="6" class="w-full mt-1 rounded-md border-slate-300 bg-slate-50 p-2 border text-sm" placeholder="Paste the job post here..." required></textarea>
                        </div>
                        <button type="submit" id="saveBtn" class="w-full bg-slate-900 text-white py-2 rounded-lg hover:bg-slate-800 transition font-medium">
                            💾 Save Job
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL -->
    <div id="letterModal" class="fixed inset-0 bg-gray-900 bg-opacity-50 hidden flex items-center justify-center z-50 backdrop-blur-sm">
        <div class="bg-white w-full max-w-2xl rounded-xl shadow-2xl overflow-hidden transform transition-all scale-100 p-0">

            <div class="bg-slate-900 px-6 py-4 flex justify-between items-center">
                <h3 class="text-white font-bold text-lg">📄 Generated Cover Letter</h3>
                <button id="closeModalBtn" class="text-slate-400 hover:text-white transition">
                    ✖
                </button>
            </div>

            <div class="p-6 bg-slate-50 max-h-[70vh] overflow-y-auto">
                <div id="modalContent" class="text-slate-700 whitespace-pre-wrap font-sans leading-relaxed text-sm">
                </div>
            </div>

            <div class="px-6 py-4 bg-white border-t flex justify-end gap-2">
                <button id="copyBtn" class="bg-blue-100 text-blue-700 px-4 py-2 rounded-lg hover:bg-blue-200 font-bold transition flex items-center gap-2">
                    📋 Copy Text
                </button>
                <button id="closeModalFooterBtn" class="bg-slate-200 text-slate-700 px-4 py-2 rounded-lg hover:bg-slate-300 font-bold transition">
                    Close
                </button>
            </div>
        </div>
    </div>
</body>

</html>
