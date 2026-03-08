<template>
  <div class="min-h-screen bg-white text-gray-900 font-sans">
    <header class="sticky top-0 z-20 bg-white border-b border-gray-200 px-4 py-3">
      <a href="https://smartmacmane.dev" class="inline-flex items-center gap-2">
        <img src="/smart-macmane-logo.png" alt="Smart Macmane" class="h-10 w-10" />
        <span class="font-semibold text-sm hidden sm:inline">Smart Macmane</span>
      </a>
    </header>
    <main class="max-w-2xl mx-auto px-4 py-10">
      <h1 class="text-2xl font-bold border-b-2 border-gray-900 pb-2 mb-6">Privacy notice</h1>
      <p class="text-sm text-gray-600 mb-6">Last updated: March 2026</p>
      <div class="prose prose-gray max-w-none space-y-4 text-gray-800">
        <p>Smart Macmane (“we”) operates the proposal site at proposal.smartmacmane.co.za. This notice explains how we handle your data when you use the proposal flow.</p>
        <h2 class="text-lg font-bold mt-6 mb-2">What we collect</h2>
        <ul class="list-disc pl-6 space-y-1">
          <li><strong>Email address</strong> – When you request access to a proposal or submit a response, we use your email to identify your proposal and to contact you.</li>
          <li><strong>Response data</strong> – If you submit a response (Accept or Decline), we collect: full name, date, email, phone, company, your decision, optional reason for declining, and your signature. This is sent to our sales team and used only to process your response and follow up.</li>
        </ul>
        <h2 class="text-lg font-bold mt-6 mb-2">How we use it</h2>
        <ul class="list-disc pl-6 space-y-1">
          <li>To deliver and display your proposal.</li>
          <li>To record and communicate your acceptance or decline to our team.</li>
          <li>To contact you in relation to the proposal (e.g. next steps, contract, or feedback).</li>
        </ul>
        <h2 class="text-lg font-bold mt-6 mb-2">Where it is stored</h2>
        <p>Proposal access tokens and linked email addresses are stored in a data file on our server. Response details (name, email, phone, company, signature, etc.) are sent by email to our sales team and may be stored in our email and CRM systems.</p>
        <h2 class="text-lg font-bold mt-6 mb-2">Retention</h2>
        <p>We keep proposal and response data for as long as needed to fulfil the proposal process and any resulting business relationship, and for legitimate business and legal purposes. If you want your data deleted after the process is complete, contact us at <a href="mailto:sales@smartmacmane.co.za" class="underline">sales@smartmacmane.co.za</a>.</p>
        <h2 class="text-lg font-bold mt-6 mb-2">Security and sharing</h2>
        <p>We do not sell your data. We use it only as described above. Data is transmitted over HTTPS in production. Access to the proposal data and emails is restricted to authorised personnel.</p>
        <h2 class="text-lg font-bold mt-6 mb-2">Your rights</h2>
        <p>You can ask us what data we hold about you and request correction or deletion, subject to applicable law (e.g. POPIA/GDPR). Contact: <a href="mailto:sales@smartmacmane.co.za" class="underline">sales@smartmacmane.co.za</a>.</p>
        <h2 class="text-lg font-bold mt-6 mb-2">Changes</h2>
        <p>We may update this notice from time to time. The “Last updated” date at the top will change when we do.</p>
      </div>
      <p class="mt-10">
        <RouterLink :to="backTo" class="text-gray-900 font-semibold underline">{{ backLabel }}</RouterLink>
      </p>
    </main>
  </div>
</template>

<script setup>
import { computed } from 'vue';
import { useRoute, RouterLink } from 'vue-router';

const route = useRoute();
const backTo = computed(() => {
  const token = route.query.token;
  return token ? { path: `/p/${token}` } : { path: '/' };
});
const backLabel = computed(() => (route.query.token ? 'Back to proposal' : 'Back to home'));
</script>
