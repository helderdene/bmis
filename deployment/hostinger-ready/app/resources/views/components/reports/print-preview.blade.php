@props([
    'title' => 'Print Preview',
    'reportUrl' => '',
    'reportType' => 'General'
])

<div class="print-preview-container">
    <div class="flex items-center justify-between bg-gray-50 px-4 py-3 border-b">
        <div>
            <h3 class="text-lg font-medium text-gray-900">{{ $title }}</h3>
            <p class="text-sm text-gray-600">Preview how your report will appear when printed</p>
        </div>
        <div class="flex space-x-3">
            <button onclick="window.print()" 
                    class="inline-flex items-center px-4 py-2 bg-gov-primary-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gov-primary-700 focus:bg-gov-primary-700 active:bg-gov-primary-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                </svg>
                Print
            </button>
            @if($reportUrl)
            <a href="{{ $reportUrl }}" target="_blank"
               class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:opacity-25 transition ease-in-out duration-150">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                Download PDF
            </a>
            @endif
        </div>
    </div>
    
    <div class="print-preview-content bg-white" style="min-height: 600px;">
        {{ $slot }}
    </div>
</div>

<style>
@media print {
    .print-preview-container .flex {
        display: none !important;
    }
    
    .print-preview-container {
        margin: 0;
        padding: 0;
    }
    
    .print-preview-content {
        background: white !important;
    }
}

/* Preview-specific styles for screen viewing */
@media screen {
    .print-preview-content {
        box-shadow: 0 0 20px rgba(0,0,0,0.1);
        margin: 20px;
        padding: 40px;
        max-width: 210mm; /* A4 width */
        margin: 20px auto;
    }
    
    .print-preview-container {
        background: #f5f5f5;
        min-height: 100vh;
    }
}
</style>
