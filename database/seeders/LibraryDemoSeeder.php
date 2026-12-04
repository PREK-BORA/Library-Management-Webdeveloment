<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Member;
use Illuminate\Database\Seeder;

class LibraryDemoSeeder extends Seeder
{
    public function run(): void
    {
        $books = [
            ['978-0-13-468599-1', 'Clean Code', 'Robert C. Martin', 'Computer Science', 2008, 3, 'A-01'],
            ['978-1-4919-1889-0', 'Learning PHP, MySQL & JavaScript', 'Robin Nixon', 'Computer Science', 2021, 2, 'A-02'],
            ['978-0-262-03384-8', 'Introduction to Algorithms', 'Thomas H. Cormen', 'Computer Science', 2009, 0, 'A-03'],
            ['978-0-07-338309-4', 'Engineering Mechanics', 'C. Hibbeler', 'Engineering', 2016, 4, 'B-01'],
            ['978-1-118-96059-2', 'Calculus: Early Transcendentals', 'James Stewart', 'Mathematics', 2015, 5, 'C-01'],
            ['978-9-99-635712-4', 'Tum Teav', 'Preah Botumthera Som', 'Khmer Literature', 2005, 6, 'D-01'],
            ['978-0-19-431251-3', 'Oxford Practice Grammar', 'John Eastwood', 'English', 2019, 0, 'E-01'],
            ['978-0-13-235088-4', 'Clean Architecture', 'Robert C. Martin', 'Computer Science', 2017, 2, 'A-04'],
            ['978-0-321-35668-0', 'Effective Java', 'Joshua Bloch', 'Computer Science', 2018, 3, 'A-05'],
            ['978-0-13-595705-9', 'The Pragmatic Programmer', 'David Thomas', 'Computer Science', 2019, 2, 'A-06'],
            ['978-0-596-52068-7', 'JavaScript: The Good Parts', 'Douglas Crockford', 'Computer Science', 2008, 1, 'A-07'],
            ['978-0-201-63361-0', 'Design Patterns', 'Erich Gamma', 'Computer Science', 1994, 2, 'A-08'],
            ['978-0-13-110362-7', 'The C Programming Language', 'Brian W. Kernighan', 'Computer Science', 1988, 2, 'A-09'],
            ['978-0-13-468747-6', 'Refactoring', 'Martin Fowler', 'Computer Science', 2018, 1, 'A-10'],
            ['978-0-321-99278-9', 'Domain-Driven Design', 'Eric Evans', 'Computer Science', 2003, 1, 'A-11'],
            ['978-0-13-449416-6', 'Computer Networking', 'James Kurose', 'Computer Science', 2021, 3, 'A-12'],
            ['978-0-07-352332-3', 'Fundamentals of Electric Circuits', 'Charles Alexander', 'Engineering', 2016, 2, 'B-02'],
            ['978-0-13-291652-3', 'Engineering Mathematics', 'John Bird', 'Engineering', 2017, 3, 'B-03'],
            ['978-1-119-32091-3', 'Structural Analysis', 'Russell C. Hibbeler', 'Engineering', 2018, 2, 'B-04'],
            ['978-0-13-468951-5', 'Thermodynamics', 'Yunus Cengel', 'Engineering', 2019, 1, 'B-05'],
            ['978-0-321-78373-8', 'Linear Algebra and Its Applications', 'David C. Lay', 'Mathematics', 2015, 2, 'C-02'],
            ['978-0-321-99221-8', 'Discrete Mathematics', 'Kenneth Rosen', 'Mathematics', 2018, 3, 'C-03'],
            ['978-0-07-338309-5', 'Probability and Statistics', 'Jay Devore', 'Mathematics', 2015, 2, 'C-04'],
            ['978-9-92-345678-1', 'Sophat', 'Rim Kin', 'Khmer Literature', 2012, 4, 'D-02'],
            ['978-9-92-345678-2', 'The Tale of Prince Thong', 'Khmer Classics Press', 'Khmer Literature', 2010, 2, 'D-03'],
            ['978-0-19-420246-4', 'English Grammar in Use', 'Raymond Murphy', 'English', 2019, 5, 'E-02'],
            ['978-1-10-761950-0', 'The Cambridge English Course', 'Michael Swan', 'English', 2016, 2, 'E-03'],
            ['978-0-393-97917-9', 'A Short History of Nearly Everything', 'Bill Bryson', 'Science', 2003, 2, 'F-01'],
            ['978-0-14-312774-1', 'Sapiens', 'Yuval Noah Harari', 'History', 2015, 3, 'G-01'],
            ['978-0-06-231609-7', 'The Alchemist', 'Paulo Coelho', 'General', 2014, 4, 'H-01'],
        ];

        foreach ($books as [$isbn, $title, $author, $category, $year, $copies, $shelf]) {
            $isbn = str_replace('-', '', $isbn);
            Book::firstOrCreate(['isbn' => $isbn], [
                'title' => $title, 'author' => $author, 'category' => $category,
                'publication_year' => $year, 'available_copies' => $copies, 'shelf' => $shelf,
            ]);
        }

        $members = [
            ['Sok', 'Dara', 'dara.sok@student.rupp.edu.kh', '012 345 678', '2026-09-15'],
            ['Chan', 'Sophea', 'sophea.chan@student.rupp.edu.kh', '097 221 908', '2026-09-15'],
            ['Kim', 'Lida', 'lida.kim@student.rupp.edu.kh', '088 765 432', '2026-10-02'],
            ['Heng', 'Rithy', 'rithy.heng@student.rupp.edu.kh', null, '2026-10-10'],
            ['Ly', 'Bopha', 'bopha.ly@student.rupp.edu.kh', '016 554 320', '2026-10-21'],
            ['Chea', 'Vanna', 'vanna.chea@student.rupp.edu.kh', '012 880 101', '2026-09-18'],
            ['Lim', 'Sokha', 'sokha.lim@student.rupp.edu.kh', '011 456 723', '2026-09-20'],
            ['Yin', 'Malis', 'malis.yin@student.rupp.edu.kh', '096 313 778', '2026-09-24'],
            ['Kong', 'Pisey', 'pisey.kong@student.rupp.edu.kh', '010 772 441', '2026-09-27'],
            ['Mean', 'Davy', 'davy.mean@student.rupp.edu.kh', '015 600 394', '2026-10-01'],
            ['Oum', 'Sreymom', 'sreymom.oum@student.rupp.edu.kh', '092 457 119', '2026-10-04'],
            ['Touch', 'Vireak', 'vireak.touch@student.rupp.edu.kh', null, '2026-10-07'],
            ['Nget', 'Sokunthea', 'sokunthea.nget@student.rupp.edu.kh', '017 820 563', '2026-10-12'],
            ['Pich', 'Bunthoeun', 'bunthoeun.pich@student.rupp.edu.kh', '069 250 818', '2026-10-15'],
            ['Mao', 'Sophal', 'sophal.mao@student.rupp.edu.kh', '098 631 220', '2026-10-18'],
            ['Sun', 'Chanthy', 'chanthy.sun@student.rupp.edu.kh', '070 443 901', '2026-10-22'],
            ['Kea', 'Ratha', 'ratha.kea@student.rupp.edu.kh', null, '2026-10-25'],
            ['Ros', 'Sokny', 'sokny.ros@student.rupp.edu.kh', '093 557 642', '2026-10-28'],
            ['Seng', 'Dalin', 'dalin.seng@student.rupp.edu.kh', '081 667 302', '2026-11-01'],
            ['Phan', 'Kunthea', 'kunthea.phan@student.rupp.edu.kh', '012 334 590', '2026-11-04'],
        ];

        foreach ($members as [$first, $last, $email, $phone, $joined]) {
            Member::firstOrCreate(['email' => $email], [
                'first_name' => $first, 'last_name' => $last, 'phone' => $phone, 'join_date' => $joined,
            ]);
        }
    }
}
