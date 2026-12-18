<?php

namespace Database\Seeders;

use App\Enums\EventStatus;
use App\Models\Category;
use App\Models\Event;
use App\Models\OrganizerApplication;
use App\Models\Registration;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/** Yalnızca geliştirme ve sunum içindir. Hesapların şifresi: "password". */
class DemoSeeder extends Seeder
{
    public const string ADMIN_EMAIL = 'admin@example.com';

    public const string ORGANIZER_EMAIL = 'organizer@example.com';

    public const string ATTENDEE_EMAIL = 'attendee@example.com';

    private const int CROWD_SIZE = 40;

    public function run(): void
    {
        User::factory()->admin()->create(['name' => 'Deniz Aksoy', 'email' => self::ADMIN_EMAIL]);
        $attendee = User::factory()->create(['name' => 'Ece Demir', 'email' => self::ATTENDEE_EMAIL]);
        $organizers = new Collection([
            User::factory()->organizer()->create(['name' => 'Mert Kaya', 'email' => self::ORGANIZER_EMAIL]),
            User::factory()->organizer()->create(['name' => 'Selin Arslan']),
        ]);
        $crowd = User::factory(self::CROWD_SIZE)->create();

        $this->seedEvents($organizers, $crowd, $attendee);

        OrganizerApplication::factory()->for($crowd[0])->create([
            'motivation' => 'Üniversitemizin sinema kulübünü yönetiyorum. Her ay düzenlediğimiz gösterimleri buradan duyurmak istiyorum.',
        ]);
        OrganizerApplication::factory()->for($crowd[1])->create([
            'motivation' => 'Mahallemizde hafta sonları seramik atölyesi açıyorum, kontenjan takibini tek yerden yapmak istiyorum.',
        ]);
    }

    /**
     * @param  Collection<int, User>  $organizers
     * @param  Collection<int, User>  $crowd
     */
    private function seedEvents(Collection $organizers, Collection $crowd, User $attendee): void
    {
        $categoryIds = Category::pluck('id', 'slug');

        foreach ($this->events() as $index => $event) {
            $startsAt = CarbonImmutable::now()->addDays($event['in_days'])->setTimeFromTimeString($event['time']);

            $model = Event::factory()
                ->for($organizers[$index % $organizers->count()], 'organizer')
                ->startingAt($startsAt)
                ->create([
                    'category_id' => $categoryIds[$event['category']],
                    'title' => $event['title'],
                    'slug' => Str::slug($event['title']),
                    'description' => $event['description'],
                    'venue' => $event['venue'],
                    'address' => $event['address'],
                    'capacity' => $event['capacity'],
                    'status' => $event['status'] ?? EventStatus::Published,
                ]);

            $guests = $crowd->take($event['registered']);

            // Demo katılımcının panelinde yaklaşan ve geçmiş birkaç etkinlik görünsün.
            if ($event['with_attendee'] ?? false) {
                $guests = $guests->skip(1)->push($attendee);
            }

            $guests->each(fn (User $guest) => Registration::factory()->for($model)->for($guest)->create());
        }
    }

    /**
     * @return list<array{title: string, category: string, description: string, venue: string, address: string, in_days: int, time: string, capacity: int, registered: int, status?: EventStatus, with_attendee?: bool}>
     */
    private function events(): array
    {
        return [
            [
                'title' => 'Boğaz\'da Caz Akşamı',
                'category' => 'muzik',
                'description' => "Dört kişilik bir caz topluluğu, gün batımında sevilen standartları ve kendi bestelerini çalıyor.\n\nKapılar 19.30'da açılır. Oturma düzeni serbesttir, erken gelmeni öneririz.",
                'venue' => 'İskele Sahne',
                'address' => 'Sahil Caddesi No: 12, Beşiktaş / İstanbul',
                'in_days' => 6, 'time' => '20:00', 'capacity' => 40, 'registered' => 34, 'with_attendee' => true,
            ],
            [
                'title' => 'Laravel ile İlk Projen',
                'category' => 'teknoloji',
                'description' => "Sıfırdan küçük bir uygulama geliştirip yayına alıyoruz. Temel PHP bilgisi yeterli.\n\nBilgisayarını yanında getir; kurulum için ilk yarım saati ayırdık.",
                'venue' => 'Kod Atölyesi',
                'address' => 'Teknokent B Blok Kat: 2, Çankaya / Ankara',
                'in_days' => 9, 'time' => '10:00', 'capacity' => 25, 'registered' => 25, 'with_attendee' => true,
            ],
            [
                'title' => 'Sokak Fotoğrafları Sergisi',
                'category' => 'sanat',
                'description' => 'On iki amatör fotoğrafçının bir yıl boyunca aynı mahallede çektiği kareler. Açılışta fotoğrafçılarla sohbet edebilirsin.',
                'venue' => 'Galeri Avlu',
                'address' => 'Kıbrıs Şehitleri Caddesi No: 48, Konak / İzmir',
                'in_days' => 12, 'time' => '18:30', 'capacity' => 120, 'registered' => 18,
            ],
            [
                'title' => 'Belgrad Ormanı Sabah Koşusu',
                'category' => 'spor',
                'description' => 'Altı kilometrelik parkuru sohbet temposunda koşuyoruz. Bitişte çay ve simit var.',
                'venue' => 'Neşet Suyu Girişi',
                'address' => 'Belgrad Ormanı, Sarıyer / İstanbul',
                'in_days' => 3, 'time' => '08:00', 'capacity' => 60, 'registered' => 27,
            ],
            [
                'title' => 'Seramiğe Giriş Atölyesi',
                'category' => 'atolye',
                'description' => 'Çamuru yoğurmaktan sırlamaya kadar ilk kâseni yapıyorsun. Malzemelerin tamamı atölyede hazır, yanında bir önlük getirmen yeterli.',
                'venue' => 'Toprak Atölye',
                'address' => 'Moda Caddesi No: 77, Kadıköy / İstanbul',
                'in_days' => 15, 'time' => '14:00', 'capacity' => 12, 'registered' => 11,
            ],
            [
                'title' => 'Ege Zeytinyağı Tadımı',
                'category' => 'yeme-icme',
                'description' => 'Beş üreticinin erken hasat yağlarını yan yana tadıp farklarını öğreniyoruz.',
                'venue' => 'Taş Ambar',
                'address' => 'Çarşı Sokak No: 5, Urla / İzmir',
                'in_days' => 20, 'time' => '17:00', 'capacity' => 30, 'registered' => 9,
            ],
            [
                'title' => 'Yapay Zekâ ve Etik Paneli',
                'category' => 'teknoloji',
                'description' => 'Bir hukukçu, bir mühendis ve bir gazeteci, algoritmik kararların günlük hayata etkisini tartışıyor.',
                'venue' => 'Merkez Kütüphane Konferans Salonu',
                'address' => 'Üniversite Yerleşkesi, Nilüfer / Bursa',
                'in_days' => 27, 'time' => '13:30', 'capacity' => 150, 'registered' => 40,
            ],
            [
                'title' => 'Açık Mikrofon Gecesi',
                'category' => 'muzik',
                'description' => 'Sahne herkese açık: şarkı, şiir ya da stand-up. Sahneye çıkmak istersen girişte adını yazdırman yeterli.',
                'venue' => 'Bodrum Kat',
                'address' => 'Tunalı Hilmi Caddesi No: 90, Çankaya / Ankara',
                'in_days' => 34, 'time' => '21:00', 'capacity' => 50, 'registered' => 6,
            ],
            [
                'title' => 'Kısa Film Maratonu',
                'category' => 'sanat',
                'description' => 'Genç yönetmenlerden sekiz kısa film ve ardından söyleşi.',
                'venue' => 'Yazlık Sinema',
                'address' => 'Park Sokak No: 3, Muratpaşa / Antalya',
                'in_days' => 41, 'time' => '19:30', 'capacity' => 80, 'registered' => 0, 'status' => EventStatus::Draft,
            ],
            [
                'title' => 'Sahil Voleybolu Turnuvası',
                'category' => 'spor',
                'description' => 'Dörder kişilik takımlarla bir günlük turnuva.',
                'venue' => 'Halk Plajı',
                'address' => 'Sahil Yolu, Çeşme / İzmir',
                'in_days' => 18, 'time' => '11:00', 'capacity' => 48, 'registered' => 14, 'status' => EventStatus::Cancelled,
            ],
            [
                'title' => 'Ekşi Maya Ekmek Atölyesi',
                'category' => 'atolye',
                'description' => 'Kendi mayanı başlatıp ilk ekmeğini pişirdiğin yarım günlük bir çalışma.',
                'venue' => 'Fırın Mutfak',
                'address' => 'Bağdat Caddesi No: 210, Kadıköy / İstanbul',
                'in_days' => -10, 'time' => '11:00', 'capacity' => 16, 'registered' => 16, 'with_attendee' => true,
            ],
        ];
    }
}
