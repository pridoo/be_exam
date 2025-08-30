<template>
  <div class="min-h-screen bg-gray-200 flex items-center justify-center px-4">
    <div
      class="w-50 max-w-6xl grid grid-cols-1 lg:grid-cols-2 gap-0 bg-white rounded-2xl shadow-lg overflow-hidden transition-opacity transition-transform duration-700 ease-out origin-center"
      :class="{
        'opacity-100 scale-100': showForm,
        'opacity-0 scale-90': !showForm
      }"
    >
      <div class="p-8 lg:p-12 flex flex-col justify-center">
        <div class="flex items-center gap-2 mb-10">
          <span class="h-2 w-2 rounded-full bg-emerald-600"></span>
          <span class="font-semibold text-sm text-gray-700">Red's Store</span>
        </div>

        <h1 class="text-4xl font-extrabold tracking-tight text-gray-900">
          Hello<br />
          Welcome Back
        </h1>
        <p class="text-gray-500 mt-2">Hey, welcome back to your special place</p>

        <form @submit.prevent="submit" novalidate class="mt-8">
          <div class="mb-4">
            <label
              for="login"
              class="block text-gray-700 font-semibold mb-2"
            >
              Username or Email
            </label>
            <input
              id="login"
              type="text"
              v-model="form.login"
              autocomplete="username"
              class="w-full px-4 py-3 border border-gray-300 rounded-xl 
                     focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500"
              :class="{ 'border-red-500': form.errors.login }"
              required
              autofocus
            />
            <p
              v-if="form.errors.login"
              class="text-red-500 text-sm mt-1"
            >{{ form.errors.login }}</p>
          </div>

          <div class="mb-2">
            <label
              for="password"
              class="block text-gray-700 font-semibold mb-2"
            >
              Password
            </label>
            <input
              id="password"
              type="password"
              v-model="form.password"
              autocomplete="current-password"
              class="w-full px-4 py-3 border border-gray-300 rounded-xl 
                     focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500"
              :class="{ 'border-red-500': form.errors.password }"
              required
            />
            <p
              v-if="form.errors.password"
              class="text-red-500 text-sm mt-1"
            >{{ form.errors.password }}</p>
          </div>

          <div class="mb-6 flex items-center justify-between">
            <label class="inline-flex items-center gap-2">
              <input
                id="remember"
                type="checkbox"
                v-model="form.remember"
                class="h-4 w-4 text-emerald-600 border-gray-300 rounded 
                       focus:ring-emerald-500 focus:border-emerald-500 focus:outline-none"
              />
              <span class="text-gray-700 select-none">Remember me</span>
            </label>
          </div>

          <button
            type="submit"
            :disabled="form.processing"
            class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-semibold py-3 rounded-xl transition-colors disabled:opacity-50"
          >
            Sign In
          </button>
        </form>
      </div>

      <div class="hidden lg:block relative">
        <div class="absolute inset-0 bg-gradient-to-br from-emerald-600 via-emerald-400 to-emerald-700"></div>

        <div class="relative h-full flex items-center justify-center p-10">
          <img
            src="/images/login-illustration.png"
            alt="Secure login"
            class="max-h-[520px] drop-shadow-2xl"
          />

          <div class="pointer-events-none absolute -top-6 -left-6 h-24 w-24 rounded-full bg-white/20 blur-xl"></div>
          <div class="pointer-events-none absolute -bottom-8 -right-8 h-32 w-32 rounded-full bg-white/20 blur-2xl"></div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from "vue";
import { useForm } from "@inertiajs/inertia-vue3";

const form = useForm({
  login: "",
  password: "",
  remember: false,
});

const showForm = ref(false);

onMounted(() => {
  setTimeout(() => {
    showForm.value = true;
  }, 300);
});

function submit() {
  form.post(route("login"), {
    onFinish: () => form.reset("password"),
  });
}
</script>
