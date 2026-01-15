<?php

namespace Database\Seeders;

use App\Models\Services;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class ServicesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $projectData = [
            [
                'title' => 'Sliding Window',
                'photo' => '/assets/img/services/window/pgz1qkebt7ch6x8.jpg',
                'sub_category_id' => 9,
                'sub_title' => 'Aluminium sliding windows are a popular choice for quick and effective ventilation.',
                'description' => '
                Aluminium sliding windows are also useful in areas with limited space that cannot accommodate a window sash protruding inside or out – such as your laundry, kitchen or bathroom. Featuring our unique inline reveal as standard, our sliding windows offer improved thermal performance. These horizontal sliding glass windows are easy to maintain and operate, requiring minimal effort for maximum durability.',
                'images' => ['/assets/img/services/window/sliding/01g23md46pbu_za.JPG','/assets/img/services/window/sliding/kw8dst4naje07ho.JPG','/assets/img/services/window/sliding/ijhxgzc86kd_uo3.JPG','/assets/img/services/window/sliding/ta4zhpru1vwdycl.JPG'],
            ],
            [
                'title' => 'Casement Window',
                'photo' => '/assets/img/services/window/aefuhr_yj37t1ig.jpg',
                'sub_category_id' => 9,
                'sub_title' => 'Gives your home a contemporary feel',
                'description' => '
                Aluminium casement windows are the perfect choice for a contemporary feel. The exquisite slim aluminium frames allow for a wider glass area to let the light flood in. Our aluminium casement windows are also available in a range of stylish colours to complement your home.',
                'images' => ['/assets/img/services/window/casement/o4cx38051p9jkzq.JPG','/assets/img/services/window/casement/qvgzklajf6p9dcy.JPG','/assets/img/services/window/casement/5zq641ylixstv_d.JPG','/assets/img/services/window/casement/n4fcpyxik9magz7.JPG','/assets/img/services/window/casement/29v_p056q1rdoba.JPG'],
            ],
            [
                'title' => 'Top Hunting Window (Awning Window)',
                'photo' => '/assets/img/services/window/9kfnprzt7im0ylq.jpg',
                'sub_category_id' => 9,
                'sub_title' => 'Top Hung (awning window) is the perfect choice to express a modern contemporary style',
                'description' => "
                Awning windows are hinged on top and open outward, enabling ventilation without letting in rain or falling leaves. Screens are on the inside of the window, where they're more protected from the elements. They are a great choice to pair with non-operable windows, such as above or below of fixed glass panel",
                'images' => ['/assets/img/services/window/top-hung/xda7p35g4oqm_fw.JPG'],
            ],
            [
                'title' => 'Sliding Door',
                'photo' => '/assets/img/services/door/av3u0lqep1mjfny.jpg',
                'sub_category_id' => 10,
                'sub_title' => 'The Perfect transition from the inside to the outside of your property',
                'description' => '
                Aluminium sliding doors are a great option for opening up your home to the outdoors without losing valuable space on the inside or out. If you set up sliding doors between indoor and outdoor areas, you can use large glass surfaces. With this solution, you let plenty of beneficial daylight into the year-round, while also letting the surroundings outside become part of the room.
                ',
                'images' => ['/assets/img/services/door/sliding/ot26rf4pbd3ncy7.JPG','/assets/img/services/door/sliding/y5a48hf96k31leu.JPG','/assets/img/services/door/sliding/9ik3lc5snv84yht.JPG','/assets/img/services/door/sliding/8yv_9lgx4e20hqu.JPG'],
            ],
            [
                'title' => 'Swing Door',
                'photo' => '/assets/img/services/door/46subpyjr5og_nx.jpg',
                'sub_category_id' => 10,
                'sub_title' => 'Swing doors in many forms guide us comfortably through daily life.',
                'description' => '
                Swing doors take up minimal space while providing maximal opening width. The swing door, available in single and double versions, can be opened in both directions. These doors are fixed on pivot hinges which open the leaves to 90° on either side of the opening. The leaves have rounded joints enabling total opening to 180°.
                Swing doors can be locked if they are fitted with a deadlock at the top and/or bottom of the leaf.
                ',
                'images' => ['/assets/img/services/door/swing/tad6_op53u4n1lz.JPG','/assets/img/services/door/swing/p6r3wf57kzc84ov.JPG','/assets/img/services/door/swing/9rox508u4snhezj.JPG','/assets/img/services/door/swing/aldg5or1zpquh03.JPG'],
            ],
            [
                'title' => 'Folding Door',
                'photo' => '/assets/img/services/door/q6f5hxzyjk8l310.jpg',
                'sub_category_id' => 10,
                'sub_title' => 'Folding door will give your home individuality and character',
                'description' => '
                Folding doors are a great solution when space constraints make an inswing or outswing door impractical. Create a functional, open space for living, working and entertaining. Add the WOW factor to your home and seamlessly merge your patio and garden with your new living space to create a visually stunning addition to your home.
                ',
                'images' => ['/assets/img/services/door/folding/5btgkry6u8zswqj.jpg','/assets/img/services/door/folding/cl3r8ohadyupw1v.JPG','/assets/img/services/door/folding/k2r89z03xmqti45.jpg'],
            ],
            [
                'title' => 'Aluminium Curtain Wall',
                'photo' => '/assets/img/services/wall/l4x5wsh107pfovt.JPG',
                'sub_category_id' => 11,
                'sub_title' => 'With the increase in the number of high-rise buildings, curtain wall systems came into the picture.',
                'description' => '
                A curtain wall is defined as thin, usually aluminum-framed wall, containing in-fills of glass, metal panels, or thin stone. The framing is attached to the building structure and does not carry the floor or roof loads of the building.
                Curtain walls can be classified by their method of fabrication and installation into the following
                1. Stick systems and
                2. Unitized (also known as modular) systems.
                In the stick system, the curtain wall frame (mullions) and glass or opaque panels are installed and connected together piece by piece.
                In the unitized system, the curtain wall is composed of large units that are assembled and glazed in the factory, shipped to the site and erected on the building.
                ',
                'images' => ['/assets/img/services/wall/curtain/m8p0tk354en9iyd.JPG','/assets/img/services/wall/curtain/xgyn7cqps91vdba.jpg','/assets/img/services/wall/curtain/ka0t9pwz8hl6mgf.JPG','/assets/img/services/wall/curtain/uj9mwds4k1638z2.JPG','/assets/img/services/wall/curtain/n3j1yboastm8gvl.JPG'],
            ],
            [
                'title' => 'Aluminium Trellis',
                'photo' => '/assets/img/services/trellis/k_h4lqj7fw30tmi.jpg',
                'sub_category_id' => 12,
                'sub_title' => '',
                'description' => "
                A trellis, usually made from interwoven wood pieces or metal, attached to the roof or exterior walls of a house. A trellis will beautify any house as a classy and modern piece of furniture. It’s not only beautifying your property but also strong and sturdy, built to last.
                ",
                'images' => ['/assets/img/services/trellis/sub-trellis/7qt09zsef5xkrca.JPG','/assets/img/services/trellis/sub-trellis/vzu6a_ce59k84ib.JPG','/assets/img/services/trellis/sub-trellis/2n8c3qu59s1gpao.JPG','/assets/img/services/trellis/sub-trellis/_2nctw49ird3e1h.JPG'],
            ],
            [
                'title' => 'Frameless Tempered Door',
                'photo' => '/assets/img/services/frameless/bg8odcia23mnkv1.JPG',
                'sub_category_id' => 13,
                'sub_title' => 'Frameless glass doors are often used as the main entry doors of commercial buildings.',
                'description' => '
                 Frameless doors and enclosures do not have any metal framing around the glass. Panels are held in place by clips, hinges, and caulk joints. 10mm or 12mm thick glass must be used to achieve the necessary rigidity and stability. Frameless units are both the most popular and the most expensive shower doors.
                ',
                'images' => ['/assets/img/services/frameless/sub-frameless/w5zt7c1ksf8jyn0.JPG','/assets/img/services/frameless/sub-frameless/l3fiwqbnkhd58zs.JPG','/assets/img/services/frameless/sub-frameless/ky0ifv4xd8h5obl.JPG','/assets/img/services/frameless/sub-frameless/63se5xvibtu74qn.JPG'],
            ],
            [
                'title' => 'Sensor Door',
                'photo' => '/assets/img/services/sensor/1rfhwdyvsj638uk.jpg',
                'sub_category_id' => 14,
                'sub_title' => '',
                'description' => '
                Automatic sensor doors are designed with attractive framing and sleek styles to complement any entry. Glass sliding doors are ideal when it comes to unobstructed views and allowing natural light into a building. Sliding glass doors are a durable and welcoming entrance solution. Automatic sliding door operators create easy hands-free access.
                Creating an inviting and easily accessible entrance, automatic sliding doors are well suited to most organisations and commercial venues, but particularly supermarkets and hospitals because the wide access makes it easy to manoeuvre hospital beds, wheelchairs, shopping trolleys, and delivery palettes.
                ',
                'images' => [],
            ],
            [
                'title' => 'Glass Roofing (Skylight)',
                'photo' => '/assets/img/services/roofing/_izr7x5wfmkt60u.jpg',
                'sub_category_id' => 15,
                'sub_title' => '',
                'description' => '
                Glass roofs are one of the most effective ways of getting natural light into a space. Skylight systems allow you to explore new possibilities for designing buildings filled with light – with control of light intensity and energy consumption together with flexible installation.
                ',
                'images' => ['/assets/img/services/roofing/skylight/ngr3awe_tchfixu.JPG','/assets/img/services/roofing/skylight/h8ucdbzo1r0x9f4.JPG','/assets/img/services/roofing/skylight/96ki_18d04gmosb.jpg','/assets/img/services/roofing/skylight/7curfp3snhv4_mj.JPG'],
            ],
            [
                'title' => 'Glass Handrail',
                'photo' => '/assets/img/services/handrail/eq3pbvd5f8tn_yg.jpg',
                'sub_category_id' => 16,
                'sub_title' => 'Glass Handrail',
                'description' => '',
                'images' => ['/assets/img/services/handrail/sub-handrail/37gpxfdawv2kr8s.JPG','/assets/img/services/handrail/sub-handrail/s8epy5m1qg7tnuk.JPG','/assets/img/services/handrail/sub-handrail/zawm7xq9604nst5.JPG','/assets/img/services/handrail/sub-handrail/a0mgftch8no1ely.JPG','/assets/img/services/handrail/sub-handrail/ajqht0kwx8e1c52.JPG'],
            ],
            [
                'title' => 'Shower Screen',
                'photo' => '/assets/img/services/screen/r7si_wnu0xf1deg.jpg',
                'sub_category_id' => 17,
                'sub_title' => 'Shower Screen',
                'description' => '',
                'images' => ['/assets/img/services/screen/shower/847wsqe6upi3bhn.JPG','/assets/img/services/screen/shower/qkw6u39mh15etxl.JPG','/assets/img/services/screen/shower/e8zgicrus06h7bj.JPG','/assets/img/services/screen/shower/znctghx49yu5i17.JPG'],
            ],
            [
                'title' => 'Composite Panel',
                'photo' => '/assets/img/services/composite/a8oktuns9gr_jlp.JPG',
                'sub_category_id' => 18,
                'sub_title' => 'Composite Panel',
                'description' => '',
                'images' => ['/assets/img/services/composite/sub-composite/0a8wjkcfvb7_1t4.JPG','/assets/img/services/composite/sub-composite/ihvt36oapu8gmy1.JPG','/assets/img/services/composite/sub-composite/lekq7p9g0umxyrv.JPG','/assets/img/services/composite/sub-composite/60tmx8u2fzbhrc4.JPG'],
            ],
        ];

        foreach($projectData as $project){
            Services::create([
                'title' => $project['title'],
                'photo' => $project['photo'],
                'sub_title' => $project['sub_title'],
                'sub_category_id' => $project['sub_category_id'],
                'description' => $project['description'],
                'images' => json_encode($project['images']),
            ]);
        }
    }
}
