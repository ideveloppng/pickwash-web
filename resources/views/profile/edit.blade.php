<x-app-layout>
    <div class="min-h-screen bg-gradient-to-br from-slate-50 via-blue-50/30 to-indigo-50/20">
        <div class="p-6 lg:p-8 space-y-8 pb-40" x-data="{
            openAddressModal: false,
            openCardModal: false,
            imageUrl: '{{ auth()->user()->profile_image ? asset('storage/'.auth()->user()->profile_image) : 'https://ui-avatars.com/api/?name='.urlencode(auth()->user()->name).'&background=1B85E7&color=fff' }}'
        }">

            <!-- HEADER SECTION -->
            <div class="bg-gradient-to-r from-blue-600 via-blue-700 to-indigo-700 rounded-3xl p-8 text-white shadow-2xl shadow-blue-500/25 relative overflow-hidden">
                <div class="absolute top-0 right-0 w-32 h-32 bg-white/5 rounded-full -mr-16 -mt-16"></div>
                <div class="relative z-10">
                    <div class="flex justify-between items-start">
                        <div>
                            <h1 class="text-3xl lg:text-4xl font-black tracking-tight mb-2">My Profile</h1>
                            <p class="text-blue-100 text-lg font-medium">Manage your PickWash account settings</p>
                        </div>
                        <div class="hidden lg:block">
                            <div class="w-16 h-16 bg-white/10 rounded-2xl flex items-center justify-center backdrop-blur-sm">
                                <ion-icon name="person" class="text-3xl text-white"></ion-icon>
                            </div>
                        </div>
                    </div>
                    @if(session('success'))
                        <div class="mt-6 bg-green-500/20 backdrop-blur-md border border-green-400/30 text-green-100 px-6 py-4 rounded-2xl font-bold shadow-lg animate-fade-in">
                            <div class="flex items-center space-x-3">
                                <ion-icon name="checkmark-circle" class="text-xl"></ion-icon>
                                <span>{{ session('success') }}</span>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

        <!-- PROFILE SECTION -->
        <div class="bg-white rounded-3xl shadow-xl shadow-gray-200/50 border border-gray-100/50 overflow-hidden">
            <div class="bg-gradient-to-r from-purple-500/10 to-purple-600/10 px-8 py-6 border-b border-gray-200/50">
                <div class="flex items-center space-x-4">
                    <div class="w-12 h-12 bg-gradient-to-br from-purple-500 to-purple-600 rounded-2xl flex items-center justify-center shadow-lg shadow-purple-500/25">
                        <ion-icon name="person" class="text-2xl text-white"></ion-icon>
                    </div>
                    <div>
                        <h3 class="text-xl font-black text-gray-900 tracking-tight">Profile Information</h3>
                        <p class="text-gray-600 text-sm font-medium">Update your personal details and profile picture</p>
                    </div>
                </div>
            </div>

            <div class="p-8">
                <form method="post" action="{{ route('account.update') }}" enctype="multipart/form-data" class="space-y-8">
                    @csrf
                    @method('patch')

                    <!-- Profile Image -->
                    <div class="flex flex-col items-center space-y-4">
                        <div class="relative group">
                            <div class="w-32 h-32 rounded-3xl overflow-hidden border-4 border-white shadow-2xl ring-4 ring-gray-100/50">
                                <img :src="imageUrl" class="w-full h-full object-cover" alt="Profile Picture">
                            </div>
                            <label class="absolute -bottom-3 -right-3 w-12 h-12 bg-gradient-to-r from-blue-500 to-blue-600 text-white rounded-2xl flex items-center justify-center shadow-xl shadow-blue-500/25 cursor-pointer hover:shadow-2xl hover:shadow-blue-500/30 active:scale-90 transition-all duration-300 border-4 border-white group-hover:scale-110">
                                <ion-icon name="camera" class="text-lg"></ion-icon>
                                <input type="file" name="profile_image" class="hidden" @change="let file = $event.target.files[0]; if(file) { imageUrl = URL.createObjectURL(file) }" accept="image/*">
                            </label>
                        </div>
                        <div class="text-center">
                            <p class="text-sm font-bold text-gray-600">Profile Picture</p>
                            <p class="text-xs text-gray-400 font-medium mt-1">Tap the camera icon to update</p>
                        </div>
                    </div>

                    <!-- Form Fields -->
                    <div class="space-y-6">
                        <div class="space-y-2">
                            <label class="text-sm font-bold text-gray-700 flex items-center space-x-2">
                                <ion-icon name="person" class="text-lg text-blue-500"></ion-icon>
                                <span>Full Name</span>
                            </label>
                            <div class="relative">
                                <input type="text" name="name" value="{{ old('name', auth()->user()->name) }}"
                                       class="w-full bg-gradient-to-r from-gray-50 to-gray-100/50 border-2 border-gray-200/50 rounded-2xl py-4 px-6 font-bold text-gray-800 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition-all duration-300"
                                       placeholder="Enter your full name" required>
                                @error('name')
                                    <p class="text-red-500 text-xs mt-2 flex items-center space-x-1">
                                        <ion-icon name="alert-circle" class="text-sm"></ion-icon>
                                        <span>{{ $message }}</span>
                                    </p>
                                @enderror
                            </div>
                        </div>

                        <div class="space-y-2">
                            <label class="text-sm font-bold text-gray-700 flex items-center space-x-2">
                                <ion-icon name="call" class="text-lg text-green-500"></ion-icon>
                                <span>Phone Number</span>
                            </label>
                            <div class="relative">
                                <input type="tel" name="phone" value="{{ old('phone', auth()->user()->phone) }}"
                                       class="w-full bg-gradient-to-r from-gray-50 to-gray-100/50 border-2 border-gray-200/50 rounded-2xl py-4 px-6 font-bold text-gray-800 focus:border-green-500 focus:ring-4 focus:ring-green-500/10 transition-all duration-300"
                                       placeholder="Enter your phone number">
                                @error('phone')
                                    <p class="text-red-500 text-xs mt-2 flex items-center space-x-1">
                                        <ion-icon name="alert-circle" class="text-sm"></ion-icon>
                                        <span>{{ $message }}</span>
                                    </p>
                                @enderror
                            </div>
                        </div>

                        @error('profile_image')
                            <p class="text-red-500 text-xs flex items-center space-x-1">
                                <ion-icon name="alert-circle" class="text-sm"></ion-icon>
                                <span>{{ $message }}</span>
                            </p>
                        @enderror

                        <!-- Save Button -->
                        <button type="submit" class="w-full bg-gradient-to-r from-blue-500 to-blue-600 text-white py-5 rounded-2xl font-black text-sm uppercase tracking-widest shadow-xl shadow-blue-500/25 hover:shadow-2xl hover:shadow-blue-500/30 active:scale-[0.98] transition-all duration-300 flex items-center justify-center space-x-3 group">
                            <ion-icon name="save" class="text-lg group-hover:scale-110 transition-transform"></ion-icon>
                            <span>Save Profile Changes</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- PAYMENT METHODS SECTION -->
        <div class="bg-white rounded-3xl shadow-xl shadow-gray-200/50 border border-gray-100/50 overflow-hidden">
            <div class="bg-gradient-to-r from-green-500/10 to-green-600/10 px-8 py-6 border-b border-gray-200/50">
                <div class="flex flex-col space-y-4">
                    <div class="flex items-center space-x-4">
                        <div class="w-12 h-12 bg-gradient-to-br from-green-500 to-green-600 rounded-2xl flex items-center justify-center shadow-lg shadow-green-500/25">
                            <ion-icon name="card" class="text-2xl text-white"></ion-icon>
                        </div>
                        <div>
                            <h3 class="text-xl font-black text-gray-900 tracking-tight">Payment Methods</h3>
                            <p class="text-gray-600 text-sm font-medium">Manage your saved cards</p>
                        </div>
                    </div>
                    <button @click="openCardModal = true" class="bg-gradient-to-r from-green-500 to-green-600 text-white px-6 py-3 rounded-2xl font-bold text-sm shadow-lg shadow-green-500/25 hover:shadow-xl hover:shadow-green-500/30 active:scale-95 transition-all duration-300 flex items-center space-x-2 self-start">
                        <ion-icon name="add" class="text-lg"></ion-icon>
                        <span>Add Card</span>
                    </button>
                </div>
            </div>

            <div class="p-8">
                <div class="space-y-4">
                    @forelse($paymentMethods as $card)
                    <div class="bg-gradient-to-r from-gray-50 to-gray-100/50 p-6 rounded-2xl border border-gray-200/50 flex items-center justify-between hover:shadow-lg transition-all duration-300 group">
                        <div class="flex items-center space-x-4">
                            <div class="w-14 h-10 bg-white rounded-xl flex items-center justify-center p-1 border border-gray-200 shadow-sm">
                                <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/2/2a/Mastercard-logo.svg/1280px-Mastercard-logo.svg.png" class="h-full object-contain">
                            </div>
                            <div>
                                <h4 class="font-black text-gray-900 text-base">•••• {{ $card->last_four }}</h4>
                                <p class="text-sm text-gray-500 font-bold">Expires {{ $card->exp_month }}/{{ $card->exp_year }}</p>
                            </div>
                        </div>
                        <form action="{{ route('account.payment.destroy', $card->id) }}" method="POST" class="opacity-0 group-hover:opacity-100 transition-opacity">
                            @csrf @method('delete')
                            <button type="submit" class="text-red-400 hover:text-red-600 p-2 rounded-xl hover:bg-red-50 transition-all duration-300">
                                <ion-icon name="trash" class="text-xl"></ion-icon>
                            </button>
                        </form>
                    </div>
                    @empty
                    <div class="bg-gradient-to-r from-gray-50 to-gray-100/50 p-12 rounded-2xl border-2 border-dashed border-gray-200 flex flex-col items-center text-center">
                        <div class="w-16 h-16 bg-gray-200 rounded-2xl flex items-center justify-center mb-4">
                            <ion-icon name="card-outline" class="text-3xl text-gray-400"></ion-icon>
                        </div>
                        <p class="text-base font-bold text-gray-600 mb-2">No cards linked yet</p>
                        <p class="text-sm text-gray-400 font-medium">Add a payment method to get started</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- SAVED ADDRESSES SECTION -->
        <div class="bg-white rounded-3xl shadow-xl shadow-gray-200/50 border border-gray-100/50 overflow-hidden">
            <div class="bg-gradient-to-r from-orange-500/10 to-orange-600/10 px-8 py-6 border-b border-gray-200/50">
                <div class="flex items-center space-x-4">
                    <div class="w-12 h-12 bg-gradient-to-br from-orange-500 to-orange-600 rounded-2xl flex items-center justify-center shadow-lg shadow-orange-500/25">
                        <ion-icon name="location" class="text-2xl text-white"></ion-icon>
                    </div>
                    <div>
                        <h3 class="text-xl font-black text-gray-900 tracking-tight">Saved Addresses</h3>
                        <p class="text-gray-600 text-sm font-medium">Manage your delivery locations</p>
                    </div>
                </div>
            </div>

            <div class="p-8">
                <div class="space-y-4">
                    @foreach($addresses as $address)
                    <div class="bg-gradient-to-r from-gray-50 to-gray-100/50 p-6 rounded-2xl border border-gray-200/50 flex items-center justify-between hover:shadow-lg transition-all duration-300 group">
                        <div class="flex items-center space-x-4">
                            <div class="w-12 h-12 bg-gradient-to-br from-orange-500 to-orange-600 rounded-2xl flex items-center justify-center shadow-lg shadow-orange-500/25">
                                <ion-icon name="map" class="text-xl text-white"></ion-icon>
                            </div>
                            <div>
                                <h4 class="font-black text-gray-900 text-base">{{ $address->label }}</h4>
                                <p class="text-sm text-gray-500 font-medium truncate max-w-[200px]">{{ $address->address_line }}</p>
                            </div>
                        </div>
                        <form action="{{ route('addresses.destroy', $address->id) }}" method="POST" class="opacity-0 group-hover:opacity-100 transition-opacity">
                            @csrf @method('delete')
                            <button type="submit" class="text-red-400 hover:text-red-600 p-2 rounded-xl hover:bg-red-50 transition-all duration-300">
                                <ion-icon name="trash" class="text-xl"></ion-icon>
                            </button>
                        </form>
                    </div>
                    @endforeach

                    <button @click="openAddressModal = true" class="w-full py-6 border-2 border-dashed border-orange-200 rounded-2xl text-orange-600 font-bold text-base hover:bg-orange-50 hover:border-orange-300 transition-all duration-300 flex items-center justify-center space-x-3 group">
                        <ion-icon name="add-circle" class="text-2xl group-hover:scale-110 transition-transform"></ion-icon>
                        <span>Add New Location</span>
                    </button>
                </div>
            </div>
        </div>

        <!-- SUPPORT & SAFETY SECTION -->
        <div class="bg-white rounded-3xl shadow-xl shadow-gray-200/50 border border-gray-100/50 overflow-hidden">
            <div class="bg-gradient-to-r from-indigo-500/10 to-indigo-600/10 px-8 py-6 border-b border-gray-200/50">
                <div class="flex items-center space-x-4">
                    <div class="w-12 h-12 bg-gradient-to-br from-indigo-500 to-indigo-600 rounded-2xl flex items-center justify-center shadow-lg shadow-indigo-500/25">
                        <ion-icon name="help-circle" class="text-2xl text-white"></ion-icon>
                    </div>
                    <div>
                        <h3 class="text-xl font-black text-gray-900 tracking-tight">Support & Safety</h3>
                        <p class="text-gray-600 text-sm font-medium">Get help and manage your account</p>
                    </div>
                </div>
            </div>

            <div class="p-8">
                <div class="space-y-6">
                    <a href="{{ route('support') }}" class="bg-gradient-to-r from-indigo-50 to-indigo-100/50 p-6 rounded-2xl border border-indigo-200/50 flex items-center justify-between group hover:shadow-lg hover:shadow-indigo-500/10 transition-all duration-300">
                        <div class="flex items-center space-x-4">
                            <div class="w-14 h-14 bg-gradient-to-br from-indigo-500 to-indigo-600 rounded-2xl flex items-center justify-center shadow-lg shadow-indigo-500/25">
                                <ion-icon name="chatbubbles" class="text-xl text-white"></ion-icon>
                            </div>
                            <div>
                                <h4 class="font-black text-gray-900 text-lg leading-tight">Live Concierge Chat</h4>
                                <p class="text-indigo-600 text-sm font-bold">Connect with our team</p>
                            </div>
                        </div>
                        <ion-icon name="chevron-forward" class="text-indigo-400 group-hover:text-indigo-600 text-2xl group-hover:translate-x-1 transition-all"></ion-icon>
                    </a>

                    <div class="grid grid-cols-2 gap-4">
                        <a href="#" class="bg-gradient-to-r from-gray-50 to-gray-100/50 p-5 rounded-2xl border border-gray-200/50 flex flex-col items-center text-center hover:shadow-lg hover:shadow-gray-500/10 transition-all duration-300 group">
                            <div class="w-12 h-12 bg-gradient-to-br from-gray-500 to-gray-600 rounded-2xl flex items-center justify-center shadow-lg shadow-gray-500/25 mb-3 group-hover:scale-110 transition-transform">
                                <ion-icon name="document-text-outline" class="text-lg text-white"></ion-icon>
                            </div>
                            <span class="text-sm font-black text-gray-700 uppercase tracking-wide">Privacy Policy</span>
                        </a>
                        <a href="#" class="bg-gradient-to-r from-gray-50 to-gray-100/50 p-5 rounded-2xl border border-gray-200/50 flex flex-col items-center text-center hover:shadow-lg hover:shadow-gray-500/10 transition-all duration-300 group">
                            <div class="w-12 h-12 bg-gradient-to-br from-gray-500 to-gray-600 rounded-2xl flex items-center justify-center shadow-lg shadow-gray-500/25 mb-3 group-hover:scale-110 transition-transform">
                                <ion-icon name="shield-checkmark-outline" class="text-lg text-white"></ion-icon>
                            </div>
                            <span class="text-sm font-black text-gray-700 uppercase tracking-wide">Terms of Service</span>
                        </a>
                    </div>

                    <!-- DELETE ACCOUNT BUTTON -->
                    <button @click="$dispatch('open-modal', 'confirm-user-deletion')" class="w-full bg-gradient-to-r from-red-50 to-red-100/50 text-red-600 p-6 rounded-2xl border border-red-200/50 flex items-center justify-between hover:shadow-lg hover:shadow-red-500/10 transition-all duration-300 group">
                        <div class="flex items-center space-x-4">
                            <div class="w-12 h-12 bg-gradient-to-br from-red-500 to-red-600 rounded-2xl flex items-center justify-center shadow-lg shadow-red-500/25">
                                <ion-icon name="alert-circle" class="text-lg text-white"></ion-icon>
                            </div>
                            <span class="font-black text-base uppercase tracking-wide">Delete Account</span>
                        </div>
                        <ion-icon name="chevron-forward" class="text-red-400 group-hover:text-red-600 text-xl group-hover:translate-x-1 transition-all"></ion-icon>
                    </button>
                </div>
            </div>
        </div>

        <!-- LOGOUT SECTION -->
        <div class="bg-white rounded-3xl shadow-xl shadow-gray-200/50 border border-gray-100/50 overflow-hidden">
            <div class="p-8">
                <form method="POST" action="{{ route('logout') }}" class="text-center">
                    @csrf
                    <button type="submit" class="w-full bg-gradient-to-r from-gray-100 to-gray-200 text-gray-700 py-5 rounded-2xl font-black text-base uppercase tracking-widest shadow-lg shadow-gray-500/10 hover:shadow-xl hover:shadow-gray-500/20 hover:bg-gradient-to-r hover:from-gray-200 hover:to-gray-300 active:scale-[0.98] transition-all duration-300 flex items-center justify-center space-x-3 group">
                        <ion-icon name="log-out" class="text-xl group-hover:scale-110 transition-transform"></ion-icon>
                        <span>Sign Out</span>
                    </button>
                </form>
            </div>
        </div>

        <!-- MODAL: LINK NEW CARD -->
        <div x-show="openCardModal" class="fixed inset-0 z-[100] flex items-center justify-center p-6 bg-black/60 backdrop-blur-md" x-cloak x-transition>
            <div @click.away="openCardModal = false" class="bg-white w-full max-w-md rounded-3xl shadow-2xl shadow-gray-500/20 border border-gray-100/50 overflow-hidden">
                <div class="bg-gradient-to-r from-green-500/10 to-green-600/10 px-8 py-6 border-b border-gray-200/50">
                    <div class="flex items-center space-x-4">
                        <div class="w-12 h-12 bg-gradient-to-br from-green-500 to-green-600 rounded-2xl flex items-center justify-center shadow-lg shadow-green-500/25">
                            <ion-icon name="card" class="text-2xl text-white"></ion-icon>
                        </div>
                        <div>
                            <h3 class="text-xl font-black text-gray-900 tracking-tight">Link New Card</h3>
                            <p class="text-gray-600 text-sm font-medium">Add a payment method</p>
                        </div>
                    </div>
                </div>

                <form action="{{ route('account.payment.store') }}" method="POST" class="p-8 space-y-6">
                    @csrf
                    <div class="space-y-2">
                        <label class="text-sm font-bold text-gray-700 flex items-center space-x-2">
                            <ion-icon name="card" class="text-lg text-green-500"></ion-icon>
                            <span>Card Number</span>
                        </label>
                        <input type="text" name="card_number" placeholder="0000 0000 0000 0000"
                               class="w-full bg-gradient-to-r from-gray-50 to-gray-100/50 border-2 border-gray-200/50 rounded-2xl py-4 px-6 font-bold text-gray-800 focus:border-green-500 focus:ring-4 focus:ring-green-500/10 transition-all duration-300" required>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div class="space-y-2">
                            <label class="text-sm font-bold text-gray-700 flex items-center space-x-2">
                                <ion-icon name="calendar" class="text-lg text-green-500"></ion-icon>
                                <span>Expiry</span>
                            </label>
                            <input type="text" name="expiry" placeholder="MM/YY"
                                   class="w-full bg-gradient-to-r from-gray-50 to-gray-100/50 border-2 border-gray-200/50 rounded-2xl py-4 px-6 font-bold text-gray-800 focus:border-green-500 focus:ring-4 focus:ring-green-500/10 transition-all duration-300" required>
                        </div>
                        <div class="space-y-2">
                            <label class="text-sm font-bold text-gray-700 flex items-center space-x-2">
                                <ion-icon name="lock-closed" class="text-lg text-green-500"></ion-icon>
                                <span>CVV</span>
                            </label>
                            <input type="password" name="cvv" placeholder="***"
                                   class="w-full bg-gradient-to-r from-gray-50 to-gray-100/50 border-2 border-gray-200/50 rounded-2xl py-4 px-6 font-bold text-gray-800 focus:border-green-500 focus:ring-4 focus:ring-green-500/10 transition-all duration-300" required>
                        </div>
                    </div>

                    <div class="flex space-x-3 pt-6">
                        <button type="button" @click="openCardModal = false" class="flex-1 py-4 text-gray-500 font-bold uppercase text-sm bg-gray-100 rounded-2xl hover:bg-gray-200 transition-all duration-300">Cancel</button>
                        <button type="submit" class="flex-[2] bg-gradient-to-r from-green-500 to-green-600 text-white py-4 rounded-2xl font-black text-sm uppercase shadow-xl shadow-green-500/25 hover:shadow-2xl hover:shadow-green-500/30 active:scale-[0.98] transition-all duration-300 flex items-center justify-center space-x-2">
                            <ion-icon name="checkmark-circle" class="text-lg"></ion-icon>
                            <span>Verify & Save</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- MODAL: NEW LOCATION -->
        <div x-show="openAddressModal" class="fixed inset-0 z-[100] flex items-center justify-center p-6 bg-black/60 backdrop-blur-md" x-cloak x-transition>
            <div @click.away="openAddressModal = false" class="bg-white w-full max-w-md rounded-3xl shadow-2xl shadow-gray-500/20 border border-gray-100/50 overflow-hidden">
                <div class="bg-gradient-to-r from-orange-500/10 to-orange-600/10 px-8 py-6 border-b border-gray-200/50">
                    <div class="flex items-center space-x-4">
                        <div class="w-12 h-12 bg-gradient-to-br from-orange-500 to-orange-600 rounded-2xl flex items-center justify-center shadow-lg shadow-orange-500/25">
                            <ion-icon name="location" class="text-2xl text-white"></ion-icon>
                        </div>
                        <div>
                            <h3 class="text-xl font-black text-gray-900 tracking-tight">New Location</h3>
                            <p class="text-gray-600 text-sm font-medium">Add a delivery address</p>
                        </div>
                    </div>
                </div>

                <form action="{{ route('addresses.store') }}" method="POST" class="p-8 space-y-6">
                    @csrf
                    <div class="space-y-2">
                        <label class="text-sm font-bold text-gray-700 flex items-center space-x-2">
                            <ion-icon name="bookmark" class="text-lg text-orange-500"></ion-icon>
                            <span>Address Label</span>
                        </label>
                        <input type="text" name="label" placeholder="e.g. Home, Work, Office"
                               class="w-full bg-gradient-to-r from-gray-50 to-gray-100/50 border-2 border-gray-200/50 rounded-2xl py-4 px-6 font-bold text-gray-800 focus:border-orange-500 focus:ring-4 focus:ring-orange-500/10 transition-all duration-300" required>
                    </div>

                    <div class="space-y-2">
                        <label class="text-sm font-bold text-gray-700 flex items-center space-x-2">
                            <ion-icon name="map" class="text-lg text-orange-500"></ion-icon>
                            <span>Full Address</span>
                        </label>
                        <textarea name="address_line" rows="3" placeholder="Enter your complete street address"
                                  class="w-full bg-gradient-to-r from-gray-50 to-gray-100/50 border-2 border-gray-200/50 rounded-2xl py-4 px-6 font-bold text-gray-800 focus:border-orange-500 focus:ring-4 focus:ring-orange-500/10 transition-all duration-300 resize-none" required></textarea>
                    </div>

                    <div class="flex space-x-3 pt-6">
                        <button type="button" @click="openAddressModal = false" class="flex-1 py-4 text-gray-500 font-bold uppercase text-sm bg-gray-100 rounded-2xl hover:bg-gray-200 transition-all duration-300">Cancel</button>
                        <button type="submit" class="flex-[2] bg-gradient-to-r from-orange-500 to-orange-600 text-white py-4 rounded-2xl font-black text-sm uppercase shadow-xl shadow-orange-500/25 hover:shadow-2xl hover:shadow-orange-500/30 active:scale-[0.98] transition-all duration-300 flex items-center justify-center space-x-2">
                            <ion-icon name="checkmark-circle" class="text-lg"></ion-icon>
                            <span>Save Location</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- MODAL: ACCOUNT DELETION -->
    <x-modal name="confirm-user-deletion" focusable>
        <div class="p-8 text-center">
            <div class="w-20 h-20 bg-gradient-to-br from-red-500 to-red-600 rounded-3xl flex items-center justify-center mx-auto mb-6 shadow-2xl shadow-red-500/25">
                <ion-icon name="trash" class="text-4xl text-white"></ion-icon>
            </div>
            <h2 class="text-2xl font-black text-gray-900 tracking-tight mb-4">Delete Account?</h2>
            <p class="text-gray-600 font-medium leading-relaxed mb-8 text-base">This will erase all your history in PickWash. This action cannot be undone.</p>

            <form method="post" action="{{ route('account.destroy') }}" class="space-y-4">
                @csrf
                @method('delete')
                <div class="flex space-x-3">
                    <button type="button" @click="$dispatch('close-modal')" class="flex-1 py-4 text-gray-500 font-bold uppercase text-sm bg-gray-100 rounded-2xl hover:bg-gray-200 transition-all duration-300">Cancel</button>
                    <button type="submit" class="flex-[2] bg-gradient-to-r from-red-500 to-red-600 text-white py-4 rounded-2xl font-black text-sm uppercase shadow-xl shadow-red-500/25 hover:shadow-2xl hover:shadow-red-500/30 active:scale-[0.98] transition-all duration-300 flex items-center justify-center space-x-2">
                        <ion-icon name="warning" class="text-lg"></ion-icon>
                        <span>Delete Account</span>
                    </button>
                </div>
            </form>
    </x-modal>
</x-app-layout>