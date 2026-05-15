@extends('layouts.app')
@section('content')
@include('layouts.staffhead')
<body class="min-h-screen bg-gradient-to-b from-[#f9fbff] to-[#f4f7fc] font-sans text-slate-800 px-6 py-10">

    <div class="max-w-6xl mx-auto grid grid-cols-1 lg:grid-cols-2 gap-6 mt-20">

        <!-- Left Card -->
<div class="bg-white border border-[#e9eef8] rounded-[24px] shadow-[0_18px_40px_rgba(37,61,108,0.08)] p-7 flex flex-col justify-between min-h-[520px]">
    <div>
        <h2 class="text-[20px] font-extrabold text-[#18233d] mb-1">
            Add New Staff Profile
        </h2>
        <p class="text-sm leading-6 text-[#6b7890] mb-7">
            Create a detailed profile for your team member.
        </p>

        <!-- Main Content -->
        <div class="grid grid-cols-1 md:grid-cols-[1fr_220px] gap-5 items-center mb-6">
            
            <!-- Feature List -->
            <div class="space-y-5">
                <div class="flex items-start gap-3 text-[15px] leading-6 text-[#5a6782]">
                    <span class="mt-1.5 flex h-5 w-5 items-center justify-center rounded-full border border-[#ffd4dc] bg-[#fff5f7] text-[10px] text-[#ff6b81] shrink-0">
                        <i class="fa-solid fa-circle text-[6px]"></i>
                    </span>
                    <span>Showcase engineers, foremen and supervisors</span>
                </div>

                <div class="flex items-start gap-3 text-[15px] leading-6 text-[#5a6782]">
                    <span class="mt-1.5 flex h-5 w-5 items-center justify-center rounded-full border border-[#ffd4dc] bg-[#fff5f7] text-[10px] text-[#ff6b81] shrink-0">
                        <i class="fa-solid fa-circle text-[6px]"></i>
                    </span>
                    <span>Highlight expertise and qualifications</span>
                </div>

                <div class="flex items-start gap-3 text-[15px] leading-6 text-[#5a6782]">
                    <span class="mt-1.5 flex h-5 w-5 items-center justify-center rounded-full border border-[#ffd4dc] bg-[#fff5f7] text-[10px] text-[#ff6b81] shrink-0">
                        <i class="fa-solid fa-circle text-[6px]"></i>
                    </span>
                    <span>Build stronger client trust and team credibility</span>
                </div>
            </div>

            <!-- Illustration Area -->
            <div class="relative h-[210px] w-full overflow-hidden rounded-[24px] bg-gradient-to-br from-[#eef6ff] via-[#f6faff] to-[#edf5ff] border border-[#e6eef9] flex items-end justify-center">
                
                <!-- Decorative Bg -->
                <div class="absolute left-6 bottom-10 h-28 w-28 rounded-full bg-[#dfeeff]/70 blur-sm"></div>
                <div class="absolute right-6 top-6 h-24 w-24 rounded-full bg-[#e9f3ff] blur-sm"></div>
                <div class="absolute inset-0 opacity-40">
                    <div class="absolute top-4 left-8 w-1.5 h-1.5 bg-[#bfd6f6] rounded-full"></div>
                    <div class="absolute top-8 left-16 w-2 h-2 bg-[#d4e5fb] rounded-full"></div>
                    <div class="absolute top-10 right-16 w-1.5 h-1.5 bg-[#c5daf6] rounded-full"></div>
                    <div class="absolute top-20 right-8 w-2 h-2 bg-[#d4e5fb] rounded-full"></div>
                    <div class="absolute bottom-20 left-10 w-1.5 h-1.5 bg-[#c5daf6] rounded-full"></div>
                    <div class="absolute bottom-10 right-14 w-1.5 h-1.5 bg-[#bfd6f6] rounded-full"></div>
                </div>

                <!-- Floating Icons -->
                <div class="absolute top-5 left-5 h-9 w-9 rounded-xl bg-[#8eb8f4] shadow-md flex items-center justify-center text-white">
                    <i class="fa-solid fa-check text-sm"></i>
                </div>

                <div class="absolute top-5 right-5 h-9 w-9 rounded-xl bg-white border border-[#d9e7f8] shadow-sm flex items-center justify-center text-[#7ea7df]">
                    <i class="fa-solid fa-briefcase-medical text-sm"></i>
                </div>

                <div class="absolute bottom-5 left-5 h-10 w-10 rounded-xl bg-white border border-[#d9e7f8] shadow-sm flex items-center justify-center text-[#98b9e8]">
                    <i class="fa-solid fa-screwdriver-wrench text-sm"></i>
                </div>

                <!-- Characters -->
                <div class="relative z-10 flex items-end gap-4 pb-0">
                    <!-- Male Engineer -->
                    <div class="relative flex flex-col items-center">
                        <!-- Helmet -->
                        <div class="absolute top-[8px] w-[58px] h-[24px] bg-[#f3c547] rounded-t-full border border-[#dca62f] z-20"></div>
                        <div class="absolute top-[22px] w-[62px] h-[10px] bg-[#e0ae32] rounded-full z-20"></div>

                        <!-- Head -->
                        <div class="mt-8 w-[58px] h-[58px] rounded-full bg-[#ffd9c6] border-[4px] border-[#f6fbff] z-10"></div>

                        <!-- Body -->
                        <div class="relative -mt-2 w-[84px] h-[88px] rounded-t-[22px] bg-[#4b78c7] border border-[#3d66af] overflow-hidden">
                            <!-- Vest -->
                            <div class="absolute left-[28px] top-0 h-full w-[28px] bg-[#f0c542]"></div>
                            <div class="absolute left-[12px] top-0 w-[18px] h-full bg-[#f7d56f] skew-x-[-18deg]"></div>
                            <div class="absolute right-[12px] top-0 w-[18px] h-full bg-[#f7d56f] skew-x-[18deg]"></div>
                        </div>

                        <!-- Blueprint -->
                        <div class="absolute bottom-4 left-[-8px] w-[42px] h-[30px] bg-[#d7e7ff] border border-[#adc8f5] rounded-[8px] rotate-[-14deg]"></div>
                    </div>

                    <!-- Female Engineer -->
                    <div class="relative flex flex-col items-center">
                        <!-- Helmet -->
                        <div class="absolute top-[14px] w-[56px] h-[22px] bg-[#f7fbff] rounded-t-full border border-[#cdddf3] z-20"></div>
                        <div class="absolute top-[26px] w-[60px] h-[9px] bg-[#dde9f8] rounded-full z-20"></div>

                        <!-- Head -->
                        <div class="mt-10 w-[54px] h-[54px] rounded-full bg-[#ffe1d2] border-[4px] border-white z-10"></div>

                        <!-- Body -->
                        <div class="relative -mt-2 w-[76px] h-[84px] rounded-t-[22px] bg-white border border-[#d7e4f5] overflow-hidden">
                            <div class="absolute left-[18px] top-0 w-[14px] h-full bg-[#edf4fd] skew-x-[-12deg]"></div>
                            <div class="absolute right-[18px] top-0 w-[14px] h-full bg-[#edf4fd] skew-x-[12deg]"></div>
                        </div>

                        <!-- Clipboard -->
                        <div class="absolute bottom-5 right-[-10px] w-[28px] h-[42px] bg-[#5d87c8] border border-[#4f76b0] rounded-[8px] rotate-[10deg]"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bottom Info Box -->
        <div class="bg-gradient-to-r from-[#f8fbff] to-[#eef5ff] border border-[#e4eefb] rounded-[18px] p-5">
            <div class="space-y-3 text-[15px] text-[#586883]">
                <div class="flex items-start gap-2.5">
                    <span class="mt-0.5 text-[#8bb7f0]">
                        <i class="fa-solid fa-circle-check"></i>
                    </span>
                    <span>Showcase expertise and reliability</span>
                </div>

                <div class="flex items-start gap-2.5">
                    <span class="mt-0.5 text-[#8bb7f0]">
                        <i class="fa-solid fa-circle-check"></i>
                    </span>
                    <span>Present key team members</span>
                </div>

                <div class="flex items-start gap-2.5">
                    <span class="mt-0.5 text-[#8bb7f0]">
                        <i class="fa-solid fa-circle-check"></i>
                    </span>
                    <span>Includes roles like Engineer, Foreman, Supervisor</span>
                </div>
            </div>
        </div>
    </div>
</div>

        <!-- Right Card -->
        <div class="bg-white border border-line rounded-[24px] shadow-soft p-7 min-h-[520px] hover:shadow-lg hover:border-[#c9ddff] transition duration-300 transform hover:-translate-y-1">
            <h2 class="text-[20px] font-extrabold text-textMain mb-2">Staff Profile Creator</h2>
            <p class="text-sm leading-6 text-textSoft mb-7">
                Fill out this form to add a new staff member to the team.
            </p>

            <form action="{{ route('staff.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                @csrf
                
                @if ($errors->any())
                    <div class="p-4 rounded-lg bg-red-500/10 border border-red-500/30 text-red-200 text-sm">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>• {{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="group">
                    <label class="block text-[11px] font-semibold uppercase tracking-[1.6px] text-[#7d8aa5] mb-2.5">
                        Full Name
                    </label>
                    <input
                        type="text"
                        name="name"
                        placeholder="e.g. Sarah Thompson"
                        value="{{ old('name') }}"
                        class="w-full h-[52px] px-4 rounded-[14px] border border-[#d9e3f0] outline-none text-sm text-[#24324a] placeholder:text-[#a5b2c7] focus:ring-2 focus:ring-[#c9ddff] focus:border-[#9fc2ff] focus:shadow-[0_0_20px_rgba(201,221,255,0.4)] transition duration-300 transform focus:scale-[1.02]"
                    >
                </div>

                <div class="group">
                    <label class="block text-[11px] font-semibold uppercase tracking-[1.6px] text-[#7d8aa5] mb-2.5">
                        Position / Role
                    </label>
                    <input
                        type="text"
                        name="role"
                        placeholder="e.g. Engineer"
                        value="{{ old('role') }}"
                        class="w-full h-[52px] px-4 rounded-[14px] border border-[#d9e3f0] outline-none text-sm text-[#24324a] placeholder:text-[#a5b2c7] focus:ring-2 focus:ring-[#c9ddff] focus:border-[#9fc2ff] focus:shadow-[0_0_20px_rgba(201,221,255,0.4)] transition duration-300 transform focus:scale-[1.02]"
                    >
                </div>

                <div class="group">
                    <label class="block text-[11px] font-semibold uppercase tracking-[1.6px] text-[#7d8aa5] mb-2.5">
                        Bio / Description
                    </label>
                    <textarea
                        rows="4"
                        name="bio"
                        placeholder="Provide a brief bio or description..."
                        class="w-full min-h-[120px] px-4 py-4 rounded-[14px] border border-[#d9e3f0] outline-none resize-none text-sm text-[#24324a] placeholder:text-[#a5b2c7] focus:ring-2 focus:ring-[#c9ddff] focus:border-[#9fc2ff] focus:shadow-[0_0_20px_rgba(201,221,255,0.4)] transition duration-300 transform focus:scale-[1.02]"
                    >{{ old('bio') }}</textarea>
                </div>

                <div class="group">
                    <label class="block text-[11px] font-semibold uppercase tracking-[1.6px] text-[#7d8aa5] mb-2.5">
                        Profile Image
                    </label>
                    <div class="relative">
                        <input
                            type="file"
                            name="image"
                            id="imageInput"
                            accept="image/*"
                            class="absolute inset-0 w-full h-full opacity-0 cursor-pointer"
                        >
                        <div class="w-full h-[52px] px-4 rounded-[14px] border-2 border-dashed border-[#d9e3f0] outline-none text-sm text-[#24324a] focus:ring-2 focus:ring-[#c9ddff] focus:border-[#9fc2ff] transition duration-300 flex items-center justify-center gap-2 hover:border-[#9fc2ff] hover:bg-[#f8fbff] cursor-pointer group-hover:border-[#c9ddff]">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-[#7d8aa5]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                            </svg>
                            <span class="text-[#7d8aa5] font-medium">Click or drag to upload</span>
                        </div>
                    </div>
                    <p class="mt-2 text-xs text-[#a5b2c7]">PNG, JPG, GIF up to 2MB</p>
                </div>

                <script>
                    const imageInput = document.getElementById('imageInput');
                    const uploadArea = imageInput.parentElement.querySelector('div:nth-child(2)');
                    
                    imageInput.addEventListener('dragover', (e) => {
                        e.preventDefault();
                        uploadArea.classList.add('border-green-400', 'bg-green-50');
                    });
                    
                    imageInput.addEventListener('dragleave', () => {
                        uploadArea.classList.remove('border-green-400', 'bg-green-50');
                    });
                    
                    imageInput.addEventListener('change', (e) => {
                        if (e.target.files.length > 0) {
                            const fileName = e.target.files[0].name;
                            uploadArea.innerHTML = `<svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-green-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg><span class="text-green-600 font-medium">${fileName}</span>`;
                        }
                        uploadArea.classList.remove('border-green-400', 'bg-green-50');
                    });
                </script>

                <div class="flex flex-col sm:flex-row gap-4 pt-2">
                    <button
                        type="submit"
                        class="h-[52px] min-w-[160px] px-8 rounded-[14px] bg-green-500 text-white font-bold text-[17px] shadow-[0_10px_20px_rgba(16,185,129,0.22)] hover:-translate-y-0.5 hover:shadow-[0_15px_35px_rgba(16,185,129,0.35)] transition duration-300 active:scale-95"
                    >
                        Save Staff
                    </button>

                    <button
                        type="reset"
                        class="h-[52px] min-w-[150px] px-8 rounded-[14px] bg-red-500 text-white font-bold text-[17px] shadow-[0_10px_20px_rgba(239,68,68,0.22)] hover:-translate-y-0.5 hover:shadow-[0_15px_35px_rgba(239,68,68,0.35)] transition duration-300 active:scale-95"
                    >
                        Cancel
                    </button>
                </div>
            </form>
        </div>

    </div>

</body>
</html>
@endsection