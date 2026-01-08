      <!-- Left Sidebar -->
@php 
$setting = \App\Models\Setting::first();
@endphp

      <aside class="w-full mx-4 lg:px-0 lg:w-80 bg-white shadow-lg">
          <div class="flex flex-col h-full">
              <!-- User Profile Section -->
              <div class="p-8 text-center border-b-2 border-gray-300">
                  <div class="flex justify-center mb-4">
                      <div
                          class="w-32 h-32 rounded-full overflow-hidden border-4 border-primary">
                          <img
                              src="{{ auth()->user()->image ? Storage::url(auth()->user()->image) : Storage::url($setting->header_logo) }}"
                              alt="{{ auth()->user()->name }}"
                              class="w-full h-full object-cover" />
                      </div>
                  </div>
                  <div class="space-y-2">
                      <div class="font-semibold text-lg text-gray-800">{{ auth()->user()->name }}</div>
                      <div class="text-gray-600">{{ auth()->user()->phone }}</div>
                      <div class="text-gray-600"> Point : {{ auth()->user()->total_point }}</div>
                  </div>
              </div>

              <!-- Navigation Menu -->
              <nav class="flex-1 py-4">
                  <a
                      href="{{ route('dashboard') }}"
                      class="block px-8 py-4 text-gray-700 hover:bg-gray-100 transition duration-200 border-b-2 border-primary/30">
                      <div class="flex items-center">
                          <svg
                              xmlns="http://www.w3.org/2000/svg"
                              fill="none"
                              viewBox="0 0 24 24"
                              stroke-width="1.5"
                              stroke="currentColor"
                              class="w-5 h-5 mr-3">
                              <path
                                  stroke-linecap="round"
                                  stroke-linejoin="round"
                                  d="M8.25 6.75h12M8.25 12h12m-12 5.25h12M3.75 6.75h.007v.008H3.75V6.75zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zM3.75 12h.007v.008H3.75V12zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm-.375 5.25h.007v.008H3.75v-.008zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
                          </svg>
                          Order
                      </div>
                  </a>
                  <a
                      href="{{ route('user.profile') }}"
                      class="block px-8 py-4 text-gray-700 hover:bg-gray-100 transition duration-200 border-b-2 border-primary/30">
                      <div class="flex items-center">
                          <svg
                              xmlns="http://www.w3.org/2000/svg"
                              fill="none"
                              viewBox="0 0 24 24"
                              stroke-width="1.5"
                              stroke="currentColor"
                              class="w-5 h-5 mr-3">
                              <path
                                  stroke-linecap="round"
                                  stroke-linejoin="round"
                                  d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                          </svg>
                          Profile
                      </div>
                  </a>
                  <a
                      href="{{ route('user.profile.edit') }}"
                      class="block px-8 py-4 text-gray-700 hover:bg-gray-100 transition duration-200 border-b-2 border-primary/30">
                      <div class="flex items-center">
                          <svg
                              xmlns="http://www.w3.org/2000/svg"
                              fill="none"
                              viewBox="0 0 24 24"
                              stroke-width="1.5"
                              stroke="currentColor"
                              class="w-5 h-5 mr-3">
                              <path
                                  stroke-linecap="round"
                                  stroke-linejoin="round"
                                  d="M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.324.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 011.37.49l1.296 2.247a1.125 1.125 0 01-.26 1.431l-1.003.827c-.293.24-.438.613-.431.992a6.759 6.759 0 010 .255c-.007.378.138.75.43.99l1.005.828c.424.35.534.954.26 1.43l-1.298 2.247a1.125 1.125 0 01-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.57 6.57 0 01-.22.128c-.331.183-.581.495-.644.869l-.213 1.28c-.09.543-.56.941-1.11.941h-2.594c-.55 0-1.02-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 01-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 01-1.369-.49l-1.297-2.247a1.125 1.125 0 01.26-1.431l1.004-.827c.292-.24.437-.613.43-.992a6.932 6.932 0 010-.255c.007-.378-.138-.75-.43-.99l-1.004-.828a1.125 1.125 0 01-.26-1.43l1.297-2.247a1.125 1.125 0 011.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.087.22-.128.332-.183.582-.495.644-.869l.214-1.281z" />
                              <path
                                  stroke-linecap="round"
                                  stroke-linejoin="round"
                                  d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                          </svg>
                          Settings
                      </div>
                  </a>
                  <a
                      href="{{ route('user.password.edit') }}"
                      class="block px-8 py-4 text-gray-700 hover:bg-gray-100 transition duration-200 border-b-2 border-primary/30">
                      <div class="flex items-center">
                          <svg
                              xmlns="http://www.w3.org/2000/svg"
                              fill="none"
                              viewBox="0 0 24 24"
                              stroke-width="1.5"
                              stroke="currentColor"
                              class="w-5 h-5 mr-3">
                              <path
                                  stroke-linecap="round"
                                  stroke-linejoin="round"
                                  d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" />
                          </svg>
                          Password Update
                      </div>
                  </a>
                  <a
                      href="{{ route('user.coupons') }}"
                      class="block px-8 py-4 text-gray-700 hover:bg-gray-100 transition duration-200 border-b-2 border-primary/30">
                      <div class="flex items-center">
                          <svg
                                xmlns="http://www.w3.org/2000/svg"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke-width="1.5"
                                stroke="currentColor"
                                class="w-5 h-5 mr-3">
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M9 3.75H6.75A2.25 2.25 0 004.5 6v3.75a1.5 1.5 0 010 3V16.5a2.25 2.25 0 002.25 2.25H9m6 0h2.25A2.25 2.25 0 0019.5 16.5v-3.75a1.5 1.5 0 010-3V6a2.25 2.25 0 00-2.25-2.25H15m-6 0v15m6-15v15" />
                            </svg>

                          Coupon
                      </div>
                  </a>
              </nav>

              <!-- Logout Button -->
              <div class="p-4">
                <form action="{{ route('logout') }}" method="post">
                    @csrf()
                  <button type="submit"
                      class="w-full py-3 text-white font-semibold rounded-lg transition duration-200 flex items-center justify-center bg-primary">
                      <svg
                          xmlns="http://www.w3.org/2000/svg"
                          fill="none"
                          viewBox="0 0 24 24"
                          stroke-width="1.5"
                          stroke="currentColor"
                          class="w-5 h-5 mr-2">
                          <path
                              stroke-linecap="round"
                              stroke-linejoin="round"
                              d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l-3 3m0 0l3 3m-3-3h12.75" />
                      </svg>
                      Logout
                  </button>
                  </form>
              </div>
          </div>
      </aside>