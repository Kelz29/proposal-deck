<template>
  <div class="min-h-screen bg-white text-gray-900 flex flex-col items-center justify-center p-6 font-sans">
    <div id="main-content" class="w-full max-w-md flex flex-col items-center">
      <a href="https://smartmacmane.dev" class="flex justify-center mb-10">
        <img
          src="/smart-macmane-logo.png"
          alt="Smart Macmane"
          class="h-28 w-28 sm:h-32 sm:w-32"
        />
      </a>
      <div class="border-2 border-gray-900 p-8 sm:p-10">
        <h1 class="text-2xl sm:text-3xl font-black uppercase tracking-tight mb-2">
          View your proposal
        </h1>
        <p class="text-gray-600 mb-6">
          Enter the email address we sent your proposal to. We’ll take you straight to your document.
        </p>
        <form @submit.prevent="submit" class="space-y-4">
          <div>
            <label for="access-email" class="block text-sm font-bold uppercase tracking-widest text-gray-700 mb-2">Email address</label>
            <input
              id="access-email"
              v-model="email"
              type="email"
              required
              placeholder="you@example.com"
              class="w-full border-2 border-gray-900 px-4 py-3 font-medium focus:outline-none focus:ring-2 focus:ring-gray-900 focus:ring-offset-2"
            />
          </div>
          <button
            type="submit"
            :disabled="status === 'loading'"
            class="w-full border-2 border-gray-900 bg-gray-900 text-white px-6 py-4 font-black uppercase tracking-widest hover:bg-gray-800 disabled:opacity-60 transition-colors"
          >
            {{ status === 'loading' ? 'Opening…' : 'Open my proposal' }}
          </button>
        </form>
        <p v-if="status === 'error'" class="mt-4 text-red-700 font-medium text-sm">
          {{ errorMessage }}
        </p>
        <p class="mt-6 text-sm text-gray-500">
          No proposal yet?
          <a :href="`mailto:${SALES_EMAIL}`" class="underline font-medium text-gray-900">{{ SALES_EMAIL }}</a>
        </p>
        <p class="mt-4 text-sm text-gray-500">
          <RouterLink to="/privacy" class="underline font-medium text-gray-900">Privacy notice</RouterLink>
        </p>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref } from "vue";
import { useRouter, RouterLink } from "vue-router";

const SALES_EMAIL = "sales@smartmacmane.co.za";

const router = useRouter();
const email = ref("");
const status = ref(null); // null | 'loading' | 'error'
const errorMessage = ref("");

const API_BASE = import.meta.env.VITE_API_URL || "";

async function submit() {
  if (!email.value.trim()) return;
  status.value = "loading";
  errorMessage.value = "";
  try {
    const res = await fetch(`${API_BASE}/api/request-access.php`, {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify({ email: email.value.trim() }),
    });
    const data = await res.json().catch(() => ({}));
    if (!res.ok) {
      errorMessage.value = data.error || "No proposal found for this email.";
      status.value = "error";
      return;
    }
    if (data.token) {
      router.push(`/p/${data.token}`);
      return;
    }
    errorMessage.value = "No proposal found for this email.";
    status.value = "error";
  } catch (_) {
    errorMessage.value = "Something went wrong. Please try again.";
    status.value = "error";
  }
}
</script>
