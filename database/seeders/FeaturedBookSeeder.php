<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Database\Seeder;

class FeaturedBookSeeder extends Seeder
{
    public function run(): void
    {
        $featured = [
            ['Pride and Prejudice', 'Jane Austen', 1813, 'Romance', 1342, 'Jane Austen’s 1813 novel follows Elizabeth Bennet as she navigates family pressure, social status, and her own quick judgments. Set in rural English society, the story examines first impressions, personal growth, and the difficult distinction between confidence and pride. It remains popular for its wit, memorable relationships, and careful view of marriage and independence.', 'Elizabeth Bennet meets the wealthy Mr. Darcy and initially mistrusts him, but repeated encounters reveal both her prejudices and his quiet integrity. Family difficulties, mistaken judgments, and unexpected reversals eventually lead them toward honest understanding.'],
            ['The Great Gatsby', 'F. Scott Fitzgerald', 1925, 'Classic Fiction', 64317, 'F. Scott Fitzgerald’s 1925 novel unfolds around lavish Long Island parties and the hopes of the mysterious Jay Gatsby. Narrated by Nick Carraway, it examines wealth, reinvention, lost love, and the fragile American dream. The book’s restrained style and tragic ending have made it a lasting portrait of glamour and disappointment.', 'Nick observes Gatsby’s devotion to Daisy, a reunion shaped by memory, and the social tensions of wealthy New York. A destructive confrontation exposes the difference between Gatsby’s dream and reality.'],
            ['Noli Me Tangere', 'Jose Rizal', 1887, 'Historical Fiction', 6737, 'José Rizal’s 1887 novel reflects the inequalities and abuses of Spanish colonial Philippines. It follows a returning student who wants peaceful reform but encounters officials and religious authorities determined to preserve power. The story matters for its historical insight, moral conflicts, and lasting influence on Philippine society.', 'Crisostomo Ibarra returns home with plans for education and reform, only to face repression, false accusations, and personal loss. His struggle reveals the dangers of speaking honestly in a divided society.'],
            ['El Filibusterismo', 'Jose Rizal', 1891, 'Historical Fiction', 10676, 'José Rizal’s 1891 sequel portrays a colonial society where earlier hopes for peaceful reform have hardened into anger and suspicion. Its returning hero now seeks change through manipulation and planned revolt, creating tension between resistance and justice. The novel remains important for its treatment of political frustration and moral responsibility.', 'Simoun, formerly Ibarra, encourages revolution while a younger generation debates peaceful reform and violent resistance. His plans lead toward tragedy and force a final reconsideration of sacrifice.'],
            ['Frankenstein', 'Mary Shelley', 1818, 'Gothic Fiction', 84, 'Mary Shelley’s 1818 novel presents scientific ambition through the parallel experiences of Victor Frankenstein and the creature he creates. Set across laboratories and isolated landscapes, it asks how responsibility, rejection, and knowledge shape humanity. The work remains foundational for gothic fiction and early science fiction.', 'Victor creates conscious life, then abandons it in fear. The lonely creature seeks understanding and revenge, setting creator and creation on a tragic collision course.'],
            ['Dracula', 'Bram Stoker', 1897, 'Gothic Fiction', 345, 'Bram Stoker’s 1897 novel uses diaries, letters, and reports to tell of Count Dracula’s attempt to spread terror from Transylvania to England. It combines travel, gothic atmosphere, new technology, and competing ideas of faith and modern knowledge. Its epistolary form and enduring villain have shaped vampire literature worldwide.', 'Jonathan Harker encounters Dracula, while later allies in England discover his supernatural reach. A determined group pursues the count across Europe and confronts him before he can claim more victims.'],
            ["Alice's Adventures in Wonderland", 'Lewis Carroll', 1865, 'Fantasy', 11, 'Lewis Carroll’s 1865 story follows Alice into a dreamlike world governed by wordplay, paradox, and strange social rules. Written amid the Victorian interest in children’s literature, it presents curiosity as both guide and challenge. The book endures through its playful language and unconventional cast of characters.', 'Alice follows a White Rabbit and enters a court, garden, and changing rooms filled with impossible conversations. She repeatedly adapts to absurd rules before awakening from the dream.'],
            ['Jane Eyre', 'Charlotte Bronte', 1847, 'Classic Fiction', 1260, 'Charlotte Brontë’s 1847 novel traces Jane Eyre from a difficult childhood to independence through work and love. Set in several English households, it explores family, religion, gender, and moral agency. Jane’s direct voice makes her search for dignity and belonging especially memorable.', 'Jane grows into a self-reliant governess and falls in love with the secretive Mr. Rochester. A concealed marriage obstacle separates them before integrity and new circumstances allow a transformed reunion.'],
            ['Wuthering Heights', 'Emily Bronte', 1847, 'Classic Fiction', 768, 'Emily Brontë’s 1847 novel unfolds across two Yorkshire estates, where passion and resentment cross generations. Its layered narrators reveal how revenge changes every family it touches. The work remains significant for its harsh landscape, complex characters, and rejection of simple romantic conventions.', 'Heathcliff and Catherine share an intense bond that is disrupted by status and separation. Their choices shape decades of bitterness, family conflict, and a difficult path toward reconciliation.'],
            ['Moby-Dick', 'Herman Melville', 1851, 'Adventure', 2701, 'Herman Melville’s 1851 novel combines a sailor’s journey with detailed accounts of the American whaling trade. Its narrator, Ishmael, joins a ship commanded by the driven Captain Ahab. The book is admired for philosophical digressions, dramatic ocean scenes, and its examination of obsession and fate.', 'Ishmael joins the Pequod and learns that Ahab seeks the white whale Moby Dick for revenge. The voyage grows increasingly dangerous until the final hunt destroys the ship and crew.'],
            ['The Picture of Dorian Gray', 'Oscar Wilde', 1890, 'Gothic Fiction', 174, 'Oscar Wilde’s 1890 novel connects beauty, art, influence, and corruption in late Victorian London. Dorian Gray’s remarkable portrait becomes a hidden record of choices he refuses to face. The story remains a sharp exploration of vanity, moral responsibility, and the costs of a secret life.', 'Dorian remains youthful while his portrait absorbs the damage of his actions. Attracted to pleasure and protected by secrecy, he harms others until he finally confronts the changing image.'],
            ['Great Expectations', 'Charles Dickens', 1861, 'Classic Fiction', 1400, 'Charles Dickens’s 1861 novel follows Pip from a poor village childhood into a life shaped by mystery and ambition. It explores gratitude, social improvement, disappointment, and the difference between outward success and genuine kindness. The story remains notable for its vivid characters and mature coming-of-age design.', 'Pip receives a fortune and pursues a more elegant identity, becoming ashamed of those who supported him. He later learns that help came from an unexpected source and begins to judge loyalty more clearly.'],
            ['The Adventures of Sherlock Holmes', 'Arthur Conan Doyle', 1892, 'Mystery', 1661, 'Arthur Conan Doyle’s 1892 collection presents twelve cases investigated by Sherlock Holmes and narrated largely by Dr. Watson. Set in Victorian London and beyond, the stories combine close observation, disguise, and social tension. The collection established Holmes as a lasting figure in detective fiction.', 'Holmes and Watson solve separate mysteries involving theft, false identities, danger, and apparently impossible events. Careful evidence and sharp reasoning expose the people behind each deception.'],
            ['Treasure Island', 'Robert Louis Stevenson', 1883, 'Adventure', 120, 'Robert Louis Stevenson’s 1883 adventure follows a young boy who sails toward a pirate-held treasure. Set on the sea and an isolated island, it tests loyalty, courage, and the attraction of adventure. The novel helped define the modern pirate story and remains known for memorable ships and characters.', 'Jim Hawkins finds a treasure map and joins an expedition whose crew includes the persuasive pirate Long John Silver. Suspicion and mutiny threaten the voyage as Jim negotiates danger on the island.'],
            ['The Time Machine', 'H.G. Wells', 1895, 'Science Fiction', 35, 'H. G. Wells’s 1895 novella imagines a Victorian inventor traveling far into humanity’s future. The unknown world beyond his laboratory becomes an argument about technology, class, and evolution. It remains foundational science fiction for turning a mechanical fantasy into social reflection.', 'The Time Traveller visits a future divided between the peaceful Eloi and the underground Morlocks. His attempts to understand their relationship lead to danger and a larger view of civilization’s possible decline.'],
        ];

        $titles = array_column($featured, 0);

        Book::query()->update(['featured' => false]);

        foreach ($featured as [$title, $author, $year, $categoryName, $gutenbergId, $introduction, $synopsis]) {
            $category = Category::firstOrCreate(['name' => $categoryName]);

            $book = Book::updateOrCreate(
                ['title' => $title],
                [
                    'author' => $author,
                    'year' => $year,
                    'category_id' => $category->id,
                    'gutenberg_id' => $gutenbergId,
                    'is_public_domain' => true,
                    'featured' => true,
                    'introduction' => $introduction,
                    'synopsis' => $synopsis,
                    'source_url' => "https://www.gutenberg.org/ebooks/{$gutenbergId}",
                ]
            );
        }

    }
}
