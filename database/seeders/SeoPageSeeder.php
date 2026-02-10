<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SeoPage;

class SeoPageSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Trang chủ
        SeoPage::updateOrCreate(['slug' => 'home'], [
            'name' => 'Trang Chủ',
            'title_seo' => 'Cửa hàng điện máy uy tín số 1',
            'desc_seo' => 'Chuyên cung cấp...',
            'keyword_seo' => 'dien may, tivi, tu lanh'
        ]);

        // 2. Trang giới thiệu
        SeoPage::updateOrCreate(['slug' => 'about'], [
            'name' => 'Trang Giới Thiệu',
            'title_seo' => 'Về chúng tôi - Lịch sử hình thành',
            'desc_seo' => 'Hơn 10 năm kinh nghiệm...',
            'keyword_seo' => 'gioi thieu, lich su'
        ]);

        // 3. Trang liên hệ
        SeoPage::updateOrCreate(['slug' => 'contact'], [
            'name' => 'Trang Liên Hệ',
            'title_seo' => 'Liên hệ tư vấn mua hàng',
            'desc_seo' => 'Địa chỉ: 123 đường ABC...',
            'keyword_seo' => 'lien he, dia chi'
        ]);
    }
}