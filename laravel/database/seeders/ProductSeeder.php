<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Ensure core landing page & shop categories exist
        $categoriesMap = [
            'gaming' => Category::firstOrCreate(['slug' => 'gaming'], ['name' => 'Gaming']),
            'audio' => Category::firstOrCreate(['slug' => 'audio'], ['name' => 'Audio']),
            'mobile' => Category::firstOrCreate(['slug' => 'mobile'], ['name' => 'Mobile']),
            'computing' => Category::firstOrCreate(['slug' => 'computing'], ['name' => 'Computing']),
            'accessories' => Category::firstOrCreate(['slug' => 'accessories'], ['name' => 'Accessories']),
        ];

        // 2. High Quality Hardware Product Items
        $products = [
            [
                'name' => 'Volt_Mech Pro Keyboard',
                'slug' => 'volt-mech-pro-keyboard',
                'description' => 'Tactile switches, bare metal chassis, zero latency.',
                'price' => 149.99,
                'stock' => 50,
                'is_active' => true,
                'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuAWL7p3fPzE3fiiK1gmLfcwZDolaxVxCcGiNjbpj4cNbYVcvens3MyBWwjad08jIb5sqk6Nmlc8m02p2Xk-5avJVq0Zk8PwYW8iuMuU3_q2camLrtRDr4qV0SzuL-O5MhDviiUNkjwwZAs7iLoXv8Tf-S_3O3heorKGkmF0zxpJ2WSAke766D5OXovz5pmF_NUIdLAmbNxunKWaD8XMVrp8lv7d4XAJT_fXLwWBHoxkinesQgvzTJwT_g',
                'cats' => ['gaming', 'accessories'],
            ],
            [
                'name' => 'Sonic_Boom Headset X',
                'slug' => 'sonic-boom-headset-x',
                'description' => '7.1 spatial audio in an indestructible shell.',
                'price' => 189.00,
                'stock' => 45,
                'is_active' => true,
                'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuD5WO-JSfWtS3c3S9lAFx-c0LSXc6ASUtzhmCgci3YsPXMjwHJoIGjj3zWiJUolxZ8gZ9bkgoXLdEQhfiWb6QR4Aq1NogxDpf5tLFjuI3qCmHytxXy09XEITrWYyL_-QFeFlpGzUdbA8AWPvDNz6eL_IZB0H7o3Cu8mYIPUdKeXssfUiJtzk1yeB8eUvnWmB90tboZ7KOMznO_-3rJw1mnWxsHc8INk5SpXsKXyU0lVbSWiBuyGgFuxmg',
                'cats' => ['audio', 'gaming'],
            ],
            [
                'name' => 'Precision_Strike Mouse',
                'slug' => 'precision-strike-mouse',
                'description' => '24K DPI sensor. Built like a tank.',
                'price' => 69.99,
                'stock' => 120,
                'is_active' => true,
                'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuBHOsxenFWcANfvq8JFORgiHUYpKPBhKIeh42qbUKhzT3O6vzl_Dn0khl6gmGZVQbFlSdM2PjwTZ_AmKhGDoMfhXBJc-aUM-RHVPwLNUJb29oFb2-oumIkAaJOqLUlM1kjwv656voTVuSAKPruATczzEs5a9-AwPNhe6NgWI1HQGZqUcDRXDh4zLpTWGe1VFsOwjrdh5GkiOHV4mNgz_i07YZybskgx76F2yTaLFQ_Nmc3gvwlzzmuihg',
                'cats' => ['gaming', 'accessories'],
            ],
            [
                'name' => 'Core_Breaker Tower',
                'slug' => 'core-breaker-tower',
                'description' => 'Airflow optimized raw industrial chassis.',
                'price' => 210.00,
                'stock' => 15,
                'is_active' => true,
                'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuD6wYk0A8Cwk-rWe5FqFm0KeaKQRr5YF66-0cIEx2oan8TJpPna7SysOm0PBv1J4lwZI0Dvya_bqQeSdVe__uNvOei2T1dtuk3nms09LT4swOHkrmRX-QSRcjzaUL7k1nG7OQBPY5yMPmfuWQ9Z5CnGWFKeiA2-LB7cf5S-w3feVqTlZwXMnixRrxAvcI4eHgrr0ToOC5zPbKMVqA5f6QLtaPBCXD-Srq99hSYZS6q3TIcCwtJ-XFzDHQ',
                'cats' => ['computing', 'gaming'],
            ],
            [
                'name' => 'VOLT-X GAMING HEADSET',
                'slug' => 'volt-x-gaming-headset',
                'description' => '20Hz - 20,000Hz frequency, 48 Hours Continuous Battery, 2.4GHz Wireless & BT 5.2',
                'price' => 149.99,
                'stock' => 60,
                'is_active' => true,
                'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuA-WnkXHvE88XyWoqObFDfFB_v3B4QTS14qe8U6WSJUzOdOlAD50KkAkHwTB3jRU5dVTv-6hqXVLHMTsCr5nY4SJ1Ix-s3yINizeSkXsxKTTKG27h1S5q9EqHSGtDIMHtXK4bpsO2O9bU_oujgZ7wFJo55d3EPoUnsghPx297GP6ODa9hI-7S-rJLOqVzoa3onVufddzkzJaCwu2yK9ZzGPks6d74VX05jbEwY3s9_KWJWy4-fDIwpZDg',
                'cats' => ['audio', 'gaming'],
            ],
            [
                'name' => 'VOLT-KEY MECH',
                'slug' => 'volt-key-mech',
                'description' => 'Mechanical gaming keyboard with heavy, blocky keys and exposed industrial screws.',
                'price' => 99.00,
                'stock' => 85,
                'is_active' => true,
                'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuDqXyxm02HBR2ZaCMa-6bgK05Es7DXEBfAR9Iq1yVBg9csQ3jNePoh4NaAAz7_gjBARwqr74k2Lcj3KOS7jbD5O0SmEu2hnwHVHL1pHMWaBuKJaDtEznAOQ2Kgrt-tq-4_77gvZOGdaBolEnuxdUjoK3ZMJQohWKE10AyMSbEv4TUBdOftpLHFKllq7XWBUnD8_YgZ2TibzUWNlB_BhK4v99GN0BF8gzziYLXqzt6j9pfFPapWYLetHPQ',
                'cats' => ['gaming', 'accessories'],
            ],
            [
                'name' => 'NEXUS MOUSE',
                'slug' => 'nexus-mouse',
                'description' => 'A precision gaming mouse with an aggressive, skeletal geometric design.',
                'price' => 59.00,
                'stock' => 200,
                'is_active' => true,
                'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuC89ngILwJlb8fuJJ8khstvW8uZjL4lr5fVYI62YpPsr6xO6kvK76p1PCKmbwmrpQUiB4yk-O-o3nZ1kS1X379rYfhx9588T-VKd9Q7xHtQfpASwsBfEZUS8kNkD9TVGNJlEbvXb9CIHJPpmDfcFqWPm7_Wcb0AzNods9e-SNTOXUU0clHkDPEpmD3PrczcHQV4W-6p4oEBoHZfs73JDmqsNV0blSk9C5xtaab6FRBsA72zlRnqfCYqjA',
                'cats' => ['gaming', 'accessories'],
            ],
            [
                'name' => 'TITAN MAT XL',
                'slug' => 'titan-mat-xl',
                'description' => 'A heavy-duty extended gaming mousepad featuring an abstract, high-contrast geometric pattern.',
                'price' => 29.00,
                'stock' => 300,
                'is_active' => true,
                'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuBZCKa9qh_niKfgk9MLOjXJelnG77KkWNWIOCfwBDqpwuGXQ4BGsBfyrwhTEJn_XFOptf8Ytrmyui1CMffaCF8cDig2VCVgirqBe3q2mCe8jd2bJgYba7B5Ddk2UsRZQk5GBUgh6R9-7UoBv3rSbnmzGwSO_ZCGj8gUDUYeugrHAmfw0HXnKg2y0FLFhvtp_PvvFah2QMv4zm83mZ2myVEh6FM5z7vKd4tIm5fTK_k3ALIkXrB_EUaYaw',
                'cats' => ['accessories', 'gaming'],
            ],
            [
                'name' => 'ECHO CASTER',
                'slug' => 'echo-caster',
                'description' => 'A standalone studio microphone on a heavy, solid metallic desk stand.',
                'price' => 129.00,
                'stock' => 40,
                'is_active' => true,
                'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuCxZvt17X5slIJs42kK1vSyRI94lNscFQ317mZ2b91io0ZlkQ6KiqHSEPtZ6UqsS3McM9HNWNc8b2ssHDojVb4_oE0M-iBvxpKJxR9yfCJ6of2vtmPSutuOVzX7r76gg1Udk780mFNBGBtz2xOUs-OS0Bv0VuPSbpSRAG1f_4IdDYXidK_1dePGsoquIygo6d3939A81x4OVw0xUATzG2BEoG_FoPWKDwrVBL2lPOOwTHX05w08Fw8YuQ',
                'cats' => ['audio', 'accessories'],
            ],
            [
                'name' => 'VOLT_KEY PRO X',
                'slug' => 'volt-key-pro-x',
                'description' => 'Futuristic black mechanical gaming keyboard with neon green LED backlighting.',
                'price' => 199.00,
                'stock' => 25,
                'is_active' => true,
                'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuAR_GC7ddasO6GZIH9GcmeBSSlDEA8ejhgvDcdJyWxJ54TjpDCht0InYS4RN1FU0iAcFRM3m5RfjH6xBI1ugws5gRmW3TUUINEsvYUG7kwfSqq9Jw-O7pZJnF4sWiEE66NUKPqEs2WWinwqDJ5KiwrHTkoB2yv8yxFMusXeNi2ttvohdrLfOz40I2pRM7EsLnRlTDGBqPpjmj16N0dvtY9iBJuf8vwyolWVvua3R_lRACIueOFM5MHdow',
                'cats' => ['gaming', 'accessories'],
            ],
            [
                'name' => 'VOLT_EARS V2',
                'slug' => 'volt-ears-v2',
                'description' => 'High-performance wireless noise-canceling headphones in matte carbon black with electric yellow padding.',
                'price' => 349.00,
                'stock' => 30,
                'is_active' => true,
                'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuCyLT2DX6KsK_0XgwY9cuQfzgRXOy6VIKIr_WrVfRD1qly6pDyGy2N41CBrU2A2WIiatlhrpTYhegkkO2X_-VtFO132awmaYKA7VmEcSe728_9InlEA3AkXW5LAdPvyFThuXiHkwFGjJ1yehHNkPGhQJo1ySVGuwUgSgv6RXozNvbgrKHF4oKA6_OnsoT6TqV_rafkJ2jATDVKf9g3sfEhrfZ8uc1p7VTvFGdjARDsWbZeDdvatjZSUFg',
                'cats' => ['audio', 'mobile'],
            ],
            [
                'name' => 'VOLT-GPU RTX 4090',
                'slug' => 'volt-gpu-rtx-4090',
                'description' => 'Overclocked Edition high-performance computer graphics card with neon green and yellow accents.',
                'price' => 1899.00,
                'stock' => 5,
                'is_active' => true,
                'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuC3konYQ1CMOjFkZ-giwzXOAIg5UbJus4DChmni6p8jv7VIIdlgOFG7P7gR62q_GpG60H1EJRexKJ4Bxp3JJxu40H5HJOa2xvrz4gIr2Zq8BjCEXIjv20BfGQhv4Tkhpt3wOK8VZ3MMtu-nGmhL6QyVlAgHagBCIGk4Y6bPQLkWBV964TSaNFxmdo1sp-un_oWwIj6vNwHBIdDWLpxCZj7c3IR7MVTl3FHkuj2Fi88hngGTChhpLcLkzQ',
                'cats' => ['computing', 'gaming'],
            ],
            [
                'name' => 'NEO-STRIKE MECH KEYBOARD',
                'slug' => 'neo-strike-mech-keyboard',
                'description' => 'Tactile switches, per-key RGB, raw aluminum chassis.',
                'price' => 149.99,
                'stock' => 75,
                'is_active' => true,
                'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuCuruH7idqsriRmjbT711hZ1uYNmP0G_W5sJKaSXVAMSjwk9jBozhgpxD57IDDGrl9Kh8QXjLWUet61ZBXR02IijgEYDtp8XCvNaBuCGvL5k6N3Ryri_JVqh5dBL2wMT-mnu7ZzcsPNDd-TNqOhRk2sbo3c9Use8E2op0t3mT63SyufwPPTeMJ6hjzL_7UVb-8GVCVW1We18WaTKZS0F7WF-TCtpWRbHIvfTRB2Z27jvSM9gRBR_XAOiA',
                'cats' => ['gaming', 'accessories'],
            ],
            [
                'name' => 'RTX-9000 OVERCLOCK EDITION',
                'slug' => 'rtx-9000-overclock-edition',
                'description' => 'Unleash unacceptable framerates. Liquid cooling ready.',
                'price' => 899.00,
                'stock' => 12,
                'is_active' => true,
                'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuBkT7gdBCTiI-9LyldM7CCxEEq0tNw3uDeH3_-PTYlvJgnZ5Nm458eEsboUp-Egyz3o5FPZcfKsIBEVrEtiqPkCgYqRoYqpxm0rYsz0rf2KIQToP2d2rvrtTQcWeGv71_dpy1SFXwgqwULuqE0p2R84SKBcF6vTWKNaOHBD4gijV0KJJoS3dCYAS5XnqNaJ0gwt3bM6fNz7Dxu3k-p3bQ1MP_VYc3a3Z_mVcGLhndrZ71ZyQfJec1bMnQ',
                'cats' => ['computing', 'gaming'],
            ],
            [
                'name' => 'V-Tech Chronos',
                'slug' => 'v-tech-chronos',
                'description' => 'Sleek, angular smartwatch with a bright neon green display.',
                'price' => 149.00,
                'stock' => 150,
                'is_active' => true,
                'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuBL6HJ-jbMAM5sKBcOGlmKfMCGHUR1QcQ2PX9RSaMoo7HjXySo0qG_TBxBB3uaAp8VSSajDtCReQ1TwiWdY066tazslIDxiyBu_Sr8GE3aCBjjwGUfeHTv-zh2Rpo0f-7ejlDQ5Ne9e9RfYGakNKHl3fvyVwijViZ75bKw9-pc4gXu1xEokH4OUETL-SbRaksJyBwRsP5_QgsSLtS7j9zKFpnfa2q8cPGqviiymZtIK7N0HiFNUQhye5Q',
                'cats' => ['mobile', 'accessories'],
            ],
            [
                'name' => 'Sonic Buds Pro',
                'slug' => 'sonic-buds-pro',
                'description' => 'True wireless earbuds rendered in matte black with aggressive red geometric accents.',
                'price' => 89.00,
                'stock' => 200,
                'is_active' => true,
                'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuBUKKcVw0sHFAM6lPih54Vx2tnSSQfCZNBtVWxpk34vo-g3PlEl2mSjDzcWeEHb2ReE-U0Dlk4_RJWNVqiqlm_wflU-5OSt14eraq-kiFFpYecw0cGtpsgs0RDQLRn4mp--W5seZJX88k8g7xKIPFZt_qyZCdALCiS51j1AqbsThOdkrBPLJjJQ6k--kvxXTwSK1Lb0A8DZRFrraLA6u7rNwW4Ip2IH33RNVJe5HQoSF35QkPVepRSujQ',
                'cats' => ['audio', 'mobile'],
            ],
        ];

        foreach ($products as $pData) {
            $catKeys = $pData['cats'] ?? [];
            unset($pData['cats']);

            $product = Product::updateOrCreate(
                ['slug' => $pData['slug']],
                $pData
            );

            // Sync category relations
            $syncIds = [];
            foreach ($catKeys as $k) {
                if (isset($categoriesMap[$k])) {
                    $syncIds[] = $categoriesMap[$k]->id;
                }
            }
            if (!empty($syncIds)) {
                $product->categories()->sync($syncIds);
            }
        }
    }
}
