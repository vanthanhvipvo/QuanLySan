<?php

namespace Database\Seeders;

use App\Models\News;
use Illuminate\Database\Seeder;

class NewsSeeder extends Seeder
{
    public function run(): void
    {
        News::insert([
            [
                'title' => 'Giải Pickleball Mở Rộng 2024',
                'slug' => 'giai-pickleball-mo-rong-2024',
                'image' => 'https://danangfantasticity.com/wp-content/uploads/2025/03/khai-mac-giai-pickleball-thanh-pho-da-nang-mo-rong-cup-vtv8-01.jpg',
                'summary' => 'Hàng trăm vận động viên tham gia giải đấu lớn nhất miền Trung.',
                'content' => 'Nội dung chi tiết bài viết về giải Pickleball mở rộng 2024...',
                'published_at' => '2024-12-01'
            ],
            [
                'title' => 'Khánh thành 5 sân Pickleball mới',
                'slug' => 'khanh-thanh-5-san-pickleball-moi',
                'image' => 'https://anthaiautoparts.com/wp-content/uploads/2024/06/14-1024x683.jpg',
                'summary' => 'Khu thể thao mới được xây dựng đạt chuẩn thi đấu quốc tế.',
                'content' => 'Thông tin chi tiết về việc khánh thành 5 sân pickleball mới...',
                'published_at' => '2024-11-27'
            ],
            [
                'title' => 'Lớp học Pickleball miễn phí',
                'slug' => 'lop-hoc-pickleball-mien-phi',
                'image' => 'https://cdn.shopvnb.com/uploads/images/tin_tuc/hoc-pickleball-o-dau-1-1718592876.webp',
                'summary' => 'Lớp học trải nghiệm miễn phí dành cho người mới.',
                'content' => 'Chi tiết lớp học miễn phí được tổ chức tại nhiều sân...',
                'published_at' => '2024-11-20'
            ],
        ]);
    }
}
