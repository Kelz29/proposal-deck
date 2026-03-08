<template>
  <div
    class="min-h-screen bg-white text-gray-900 selection:bg-black selection:text-white overflow-x-hidden font-sans"
  >
    <a href="#main-content" class="sr-only focus:not-sr-only focus:absolute focus:top-4 focus:left-4 focus:z-[100] focus:px-4 focus:py-2 focus:bg-gray-900 focus:text-white focus:outline-none">Skip to main content</a>
    <router-view />
  </div>
</template>

<script setup>
</script>

<style>
/* Mobile: prevent horizontal overflow */
html {
  overflow-x: hidden;
}

/* Print: layout and quality */
@media print {
  @page {
    size: A4;
    margin: 12mm !important;
  }
  html {
    font-size: 10px !important;
    overflow-x: visible !important;
  }
  body {
    -webkit-print-color-adjust: exact !important;
    print-color-adjust: exact !important;
    background: #fff !important;
    padding: 0 !important;
    margin: 0 !important;
    overflow: visible !important;
  }
  /* Keep blocks from breaking in awkward places */
  section {
    break-inside: avoid;
    page-break-inside: avoid;
  }
  /* Reduce orphans and widows in text */
  p, li {
    orphans: 2;
    widows: 2;
  }
  /* Ensure table fits and doesn't overflow */
  table {
    table-layout: fixed;
  }
  /* Hide any scrollbars in print */
  .overflow-x-auto {
    overflow: visible !important;
  }
}
</style>
