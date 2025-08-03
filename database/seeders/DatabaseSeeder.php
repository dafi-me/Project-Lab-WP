<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;

use App\Models\Cloth;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        Cloth::create([
            'name' => 'Red Jacket',
            'price' => '10000',
            'size' => 'M',
            'qty' => '10',
            'img_url' => 'https://cdn.shopify.com/s/files/1/2501/3150/products/Men-Red-Genuine-Leather-Jacket-with-Black-Diamond-Quilted-Shoulders-4_2000x.jpg?v=1558812118'
        ]);

        Cloth::create([
            'name' => 'Yellow T-Shirt',
            'price' => '10000',
            'size' => 'L',
            'qty' => '8',
            'img_url' => 'https://th.bing.com/th/id/R.3c0d67aad374dcaaa900fcee1f3c2984?rik=ttOTHG5GOXoCOA&riu=http%3a%2f%2finikweb.com%2fwp-content%2fuploads%2f2015%2f02%2ft473gold.jpg&ehk=xrzNIyWCTxFodOX9nL%2fcAK3MXQ8MFZqYx3sr6jGeeKQ%3d&risl=&pid=ImgRaw&r=0'
        ]);

        Cloth::create([
            'name' => 'Brown T-Shirt',
            'price' => '10000',
            'size' => 'XL',
            'qty' => '15',
            'img_url' => 'https://th.bing.com/th/id/OIP.lu550meINhQxi2zZzK5foQHaGK?pid=ImgDet&rs=1'
        ]);

        Cloth::create([
            'name' => 'Blue Short',
            'price' => '10000',
            'size' => 'S',
            'qty' => '20',
            'img_url' => 'https://th.bing.com/th/id/OIP.RdOMJBfkwUEE63GazQaGtgHaHa?pid=ImgDet&rs=1'
        ]);

        Cloth::create([
            'name' => 'Black Short',
            'price' => '10000',
            'size' => 'S',
            'qty' => '17',
            'img_url' => 'https://www.crestedschoolwear.co.uk/wp-content/uploads/2017/02/black-short.jpg'
        ]);

        Cloth::create([
            'name' => 'Maroon Hoodie',
            'price' => '10000',
            'size' => 'L',
            'qty' => '19',
            'img_url' => 'https://th.bing.com/th/id/R.a29c58193f2dbb6bfc8a96ab57fc0270?rik=B8qIxAK%2bM5ycrg&riu=http%3a%2f%2fboomeranged.co.uk%2fwp-content%2fuploads%2f2014%2f03%2fMaroon-Hoodie3.jpg&ehk=AJlWDh1WwupJ%2fRrAm8muaH0bNiOWstd5K0U0TJgcQhY%3d&risl=&pid=ImgRaw&r=0'
        ]);

        Cloth::create([
            'name' => 'Purple Skirt',
            'price' => '10000',
            'size' => 'M',
            'qty' => '24',
            'img_url' => 'https://th.bing.com/th/id/R.452cd4fd84af33c893bb6d4a5a493f50?rik=WelTX79DaRuwMg&riu=http%3a%2f%2fimg.shein.com%2fimages%2fsheinside.com%2f201312%2f1387375737255957798.jpg&ehk=X%2bsy1MewIv77oJO7X8IKpjcf%2bDZxwvH2gbtMpkzv%2bZo%3d&risl=&pid=ImgRaw&r=0'
        ]);

        Cloth::create([
            'name' => 'Blue Jacket',
            'price' => '10000',
            'size' => 'S',
            'qty' => '17',
            'img_url' => 'https://th.bing.com/th/id/OIP.JJQ_LS0zIvLMD1URJBbUdQHaHa?pid=ImgDet&rs=1'
        ]);

        Cloth::create([
            'name' => 'Red',
            'price' => '10000',
            'size' => 'M',
            'qty' => '10',
            'img_url' => 'https://cdn.shopify.com/s/files/1/2501/3150/products/Men-Red-Genuine-Leather-Jacket-with-Black-Diamond-Quilted-Shoulders-4_2000x.jpg?v=1558812118'
        ]);

        Cloth::create([
            'name' => 'Yellow',
            'price' => '10000',
            'size' => 'L',
            'qty' => '8',
            'img_url' => 'https://th.bing.com/th/id/R.3c0d67aad374dcaaa900fcee1f3c2984?rik=ttOTHG5GOXoCOA&riu=http%3a%2f%2finikweb.com%2fwp-content%2fuploads%2f2015%2f02%2ft473gold.jpg&ehk=xrzNIyWCTxFodOX9nL%2fcAK3MXQ8MFZqYx3sr6jGeeKQ%3d&risl=&pid=ImgRaw&r=0'
        ]);

        Cloth::create([
            'name' => 'Brown',
            'price' => '10000',
            'size' => 'XL',
            'qty' => '15',
            'img_url' => 'https://th.bing.com/th/id/OIP.lu550meINhQxi2zZzK5foQHaGK?pid=ImgDet&rs=1'
        ]);

        Cloth::create([
            'name' => 'Blue',
            'price' => '10000',
            'size' => 'S',
            'qty' => '20',
            'img_url' => 'https://th.bing.com/th/id/OIP.RdOMJBfkwUEE63GazQaGtgHaHa?pid=ImgDet&rs=1'
        ]);

        Cloth::create([
            'name' => 'Black',
            'price' => '10000',
            'size' => 'S',
            'qty' => '17',
            'img_url' => 'https://www.crestedschoolwear.co.uk/wp-content/uploads/2017/02/black-short.jpg'
        ]);

        Cloth::create([
            'name' => 'Maroon',
            'price' => '10000',
            'size' => 'L',
            'qty' => '19',
            'img_url' => 'https://th.bing.com/th/id/R.a29c58193f2dbb6bfc8a96ab57fc0270?rik=B8qIxAK%2bM5ycrg&riu=http%3a%2f%2fboomeranged.co.uk%2fwp-content%2fuploads%2f2014%2f03%2fMaroon-Hoodie3.jpg&ehk=AJlWDh1WwupJ%2fRrAm8muaH0bNiOWstd5K0U0TJgcQhY%3d&risl=&pid=ImgRaw&r=0'
        ]);

        Cloth::create([
            'name' => 'Purple',
            'price' => '10000',
            'size' => 'M',
            'qty' => '24',
            'img_url' => 'https://th.bing.com/th/id/R.452cd4fd84af33c893bb6d4a5a493f50?rik=WelTX79DaRuwMg&riu=http%3a%2f%2fimg.shein.com%2fimages%2fsheinside.com%2f201312%2f1387375737255957798.jpg&ehk=X%2bsy1MewIv77oJO7X8IKpjcf%2bDZxwvH2gbtMpkzv%2bZo%3d&risl=&pid=ImgRaw&r=0'
        ]);

        Cloth::create([
            'name' => 'Navy',
            'price' => '10000',
            'size' => 'S',
            'qty' => '17',
            'img_url' => 'https://th.bing.com/th/id/OIP.JJQ_LS0zIvLMD1URJBbUdQHaHa?pid=ImgDet&rs=1'
        ]);

        User::create(
            [
               'username' => 'boutique admin',
               'email' => 'boutiqueadmin@gmail.com',
               'password' => bcrypt('@Password1'),
               'address' => 'jl.Kemanggisan Pulo',
               'phone_number' => '628787949591',
            ],
         );
    }
}
