  <footer class="w-full bg-gradient-to-br from-gray-900 via-gray-800 to-gray-900 relative overflow-hidden">
    <!-- Decorative Background Elements -->

    <div class="container mx-auto px-4 pt-12 pb-6 relative z-10">
      <!-- Main Footer Content -->
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-8 lg:gap-6">
        <!-- Company Info & Social Media -->
        <div class="space-y-6 flex flex-col justify-start items-center md:items-start">
          <!-- Logo -->
          <div class="w-32 bg-white p-3 rounded-xl shadow-lg">
            <img src="{{Storage::url($setting->footer_logo)}}" alt="{{$setting->company_name}}" class="w-full h-auto" />
          </div>

          <!-- Social Media Icons -->
          <div>
            <h4 class="text-white text-sm font-semibold mb-3 text-center md:text-left">
              Follow Us
            </h4>
            <div class="flex flex-wrap gap-3 justify-center md:justify-start">
              <a href="{{$setting->facebook}}"
                class="bg-blue-600 hover:bg-blue-700 w-10 h-10 flex items-center justify-center rounded-lg transition-all duration-300 hover:scale-110 shadow-lg"
                aria-label="Facebook">
                <i class="fab fa-facebook-f text-white"></i>
              </a>
              <a href="{{$setting->email_one}}"
                class="bg-secondary hover:bg-yellow-500 w-10 h-10 flex items-center justify-center rounded-lg transition-all duration-300 hover:scale-110 shadow-lg"
                aria-label="Email">
                <i class="fas fa-envelope text-gray-800"></i>
              </a>
              <a href="{{$setting->youtube}}"
                class="bg-primary hover:bg-red-700 w-10 h-10 flex items-center justify-center rounded-lg transition-all duration-300 hover:scale-110 shadow-lg"
                aria-label="YouTube">
                <i class="fab fa-youtube text-white"></i>
              </a>
              <a href="{{$setting->linkedin}}"
                class="bg-blue-700 hover:bg-blue-800 w-10 h-10 flex items-center justify-center rounded-lg transition-all duration-300 hover:scale-110 shadow-lg"
                aria-label="LinkedIn">
                <i class="fab fa-linkedin-in text-white"></i>
              </a>
              <a href="{{$setting->phone_one}}"
                class="bg-cardBg hover:bg-green-600 w-10 h-10 flex items-center justify-center rounded-lg transition-all duration-300 hover:scale-110 shadow-lg"
                aria-label="WhatsApp">
                <i class="fab fa-whatsapp text-white"></i>
              </a>
            </div>
          </div>
        </div>

        <!-- Customer Service -->
        <div class="space-y-4 text-left md:text-left">
          <h3 class="text-lg font-bold text-white mb-4 pb-2 border-b-2 border-primary inline-block">
            Top Categories
          </h3>
          <ul class="space-y-3 text-sm">
            @foreach($categories as $category)
            <li>
              <a href="{{ route('products') }}?category={{ $category->id }}"
                class="text-gray-300 hover:text-secondary transition-colors duration-300 flex items-center justify-start md:justify-start gap-2 group">
                <i class="fas fa-angle-right text-primary group-hover:translate-x-1 transition-transform"></i>
                <span>{{ $category->name }}</span>
              </a>
            </li>
             @endforeach
            
        </div>

        <!-- Quick Navigation -->
        <div class="space-y-4 text-left md:text-left">
          <h3 class="text-lg font-bold text-white mb-4 pb-2 border-b-2 border-primary inline-block">
             My Account
          </h3>
          <ul class="space-y-3 text-sm">
            <li>
              <a href="{{ route('dashboard') }}"
                class="text-gray-300 hover:text-secondary transition-colors duration-300 flex items-center justify-start md:justify-start gap-2 group">
                <i class="fas fa-angle-right text-primary group-hover:translate-x-1 transition-transform"></i>
                <span>My Account</span>
              </a>
            </li>
            <li>
              <a href="{{ route('products') }}"
                class="text-gray-300 hover:text-secondary transition-colors duration-300 flex items-center justify-start md:justify-start gap-2 group">
                <i class="fas fa-angle-right text-primary group-hover:translate-x-1 transition-transform"></i>
                <span>All Products</span>
              </a>
            </li>
            <li>
              <a href="{{ route('track.order') }}"
                class="text-gray-300 hover:text-secondary transition-colors duration-300 flex items-center justify-start md:justify-start gap-2 group">
                <i class="fas fa-angle-right text-primary group-hover:translate-x-1 transition-transform"></i>
                <span>Track Order</span>
              </a>
            </li>
            <li>
              <a href="javascript::void(0)" onclick="toggleCart()"
                class="text-gray-300 hover:text-secondary transition-colors duration-300 flex items-center justify-start md:justify-start gap-2 group">
                <i class="fas fa-angle-right text-primary group-hover:translate-x-1 transition-transform"></i>
                <span>Cart</span>
              </a>
            </li>
            <li>
              <a href="{{ route('checkout') }}"
                class="text-gray-300 hover:text-secondary transition-colors duration-300 flex items-center justify-start md:justify-start gap-2 group">
                <i class="fas fa-angle-right text-primary group-hover:translate-x-1 transition-transform"></i>
                <span>Checkout</span>
              </a>
            </li>
          </ul>
        </div>

        <!-- Legal Policy -->
        <div class="space-y-4 text-left md:text-left">
          <h3 class="text-lg font-bold text-white mb-4 pb-2 border-b-2 border-primary inline-block">
            Legal & Policy
          </h3>
          <ul class="space-y-3 text-sm">
            <li>
              <a href="#"
                class="text-gray-300 hover:text-secondary transition-colors duration-300 flex items-center justify-start md:justify-start gap-2 group">
                <i class="fas fa-angle-right text-primary group-hover:translate-x-1 transition-transform"></i>
                <span>Delivery Policy</span>
              </a>
            </li>
            <li>
              <a href="#"
                class="text-gray-300 hover:text-secondary transition-colors duration-300 flex items-center justify-start md:justify-start gap-2 group">
                <i class="fas fa-angle-right text-primary group-hover:translate-x-1 transition-transform"></i>
                <span>Return Policy</span>
              </a>
            </li>
            <li>
              <a href="#"
                class="text-gray-300 hover:text-secondary transition-colors duration-300 flex items-center justify-start md:justify-start gap-2 group">
                <i class="fas fa-angle-right text-primary group-hover:translate-x-1 transition-transform"></i>
                <span>Refund Policy</span>
              </a>
            </li>
            <li>
              <a href="#"
                class="text-gray-300 hover:text-secondary transition-colors duration-300 flex items-center justify-start md:justify-start gap-2 group">
                <i class="fas fa-angle-right text-primary group-hover:translate-x-1 transition-transform"></i>
                <span>Warranty Policy</span>
              </a>
            </li>
            <li>
              <a href="#"
                class="text-gray-300 hover:text-secondary transition-colors duration-300 flex items-center justify-start md:justify-start gap-2 group">
                <i class="fas fa-angle-right text-primary group-hover:translate-x-1 transition-transform"></i>
                <span>Privacy Policy</span>
              </a>
            </li>
          </ul>
        </div>

        <!-- Contact Information -->
        <div class="space-y-5 text-left md:text-left">
          <h3 class="text-lg font-bold text-white mb-4 pb-2 border-b-2 border-primary inline-block">
            Contact Information
          </h3>

          <!-- Phone -->
          <a href="tel:{{$setting->phone_one}}"
            class="text-gray-300 hover:text-secondary transition-colors duration-300 flex items-center justify-start md:justify-start gap-3 group">
            <div
              class="w-10 h-10 bg-primary rounded-lg flex items-center justify-center group-hover:scale-110 transition-transform">
              <i class="fas fa-phone text-white text-sm"></i>
            </div>
            <span class="text-sm font-medium">{{$setting->phone_one}}</span>
          </a>

          <!-- Email -->
          <a href="mailto:{{$setting->email_one}}"
            class="text-gray-300 hover:text-secondary transition-colors duration-300 flex items-center justify-start md:justify-start gap-3 group">
            <div
              class="w-10 h-10 bg-secondary rounded-lg flex items-center justify-center group-hover:scale-110 transition-transform">
              <i class="fas fa-envelope text-gray-800 text-sm"></i>
            </div>
            <span class="text-sm break-all">{{$setting->email_one}}</span>
          </a>

          <!-- Address -->
          <div class="flex items-start justify-start md:justify-start gap-3">
            <div class="w-10 h-10 bg-cardBg rounded-lg flex items-center justify-center flex-shrink-0">
              <i class="fas fa-map-marker-alt text-white text-sm"></i>
            </div>
            <div class="text-sm text-gray-300">
              <p>{{$setting->address}}</p>
            </div>
          </div>
          
          <!-- Address -->
          <div class="flex items-start justify-start md:justify-start gap-3">
            <div class="w-10 h-10 bg-cardBg rounded-lg flex items-center justify-center flex-shrink-0">
              <i class="fas fa-map-marker-alt text-white text-sm"></i>
            </div>
            <div class="text-sm text-gray-300">
              <p>{{$setting->phone_two}}</p>
            </div>
          </div>
         
        </div>
      </div>

      <!-- Copyright Section -->
      <div class="mt-12 pt-6 border-t border-gray-700">
        <div class="flex flex-col md:flex-row items-center justify-between gap-4">
          <p class="text-sm text-gray-400">
            <a href="https://chowdhuryitsolutions.com/" target="_blank">Chowdhury It Solutions</a> {{ $setting->copyright }}
          </p>
          <div class="flex items-center gap-4 text-xs text-gray-500">
            <span>Made with
              <i class="fas fa-heart text-primary animate-pulse"></i> in
              <a href="https://chowdhuryitsolutions.com/" target="_blank">Chowdhury It Solutions</a></span>
          </div>
        </div>
      </div>
    </div>

    <!-- WhatsApp Floating Button -->
    <a href="https://wa.me/{{$setting->phone_one}}" target="_blank"
      class="fixed bottom-20 right-6 bg-green-500 hover:bg-green-600 w-14 h-14 rounded-full flex items-center justify-center text-white text-2xl shadow-lg transition transform hover:scale-110 z-40">
      <i class="fab fa-whatsapp"></i>
    </a>
  </footer>