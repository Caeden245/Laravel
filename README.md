`# CHT2520 Assignment U2455068 Caeden Booth
The website is based on the FromSoftware game Dark Souls 3 and the website I have created will allow users to browses the bosses I added and see Information such as their name, location, description, Health Points (Hp) and weakness. 

The website I have created Includes function such as Create Boss which will allow for the user to add a new a new boss to the database, a delete function which will delete the boss from the database, a edit feature that will allow users to update a bosses information from the database, another function I added was user authentication that will request the user to log in to view the webpage contents and will display a message stating "please log in to see the contents of this website.

I also added verification on the create and edit that will state the user needs to insert such as if the name is blank it "states the field name is required" I also added a character limit to the name (which is 50) and require it to be a string.

for the description I also require for it to be a string but didnt add any word count as some users would want to put a full boss guide which could require thousands of words, 

for the HP I required for the user to put a minimum amount which is 1 and require for it to be an interger.

For the location its the exact same as the bossname even up to the character limit. 

for the weakness I made it a dropdown menu and will only accept if the actual weakness exists in the weakness table.

For the edit/create and delete feature I also require for the users to log into a account with role ID of 2 to edit/create and delete and if they do not have the correct role ID the options for Add new boss wont appear as a button and when they click on the hyperlink it will block them and state "you are not authorised to view this page"


One of the problems I had with this website is the Create boss function the reasoning behind why i struggled with it is because the name of the table and the foriegn key in the bosses table as the table was called weaknesses but i had also put down weakness in the code so I had to go into my code and correct them which took a while as some of them still requires for them to be called weaknesses/weakness so I was trial and error finding out which one had to be renamed or not.


as stated above for the create and edit I added limitations on what the user can add to the text boxes as shown in this code 

public function store(Request $request)
    {
        $request->validate([
            'bossname' => 'required|string|max:50',
            'description' => 'required|string',
            'hp' => 'required|integer|min:1',
            'location' => 'required|string|max:50',
            'weakness_id' => 'required|exists:weaknesses,id',
        ]);
code above belongs to Boss Controller

 I also added a primary key from the weakness table and added it to the bosses table using foreign key
$fire = DB::table('weaknesses')->where('name', 'Fire')->value('id');
  ['bossname' => 'Iudex Gundyr', 'hp' => '1037',   'location' => 'Cemetery of Ash', 'description' => 'The first mandatory boss the player faces, Iudex Gundyr has two phases', 'weakness_id' => $strike],

Code above belongs to the BossesSeeder file

The reasoning behind why laraval is useful in the use of website creation is that 

A  limitation of my website is not having the ability for users to create an account which would block them from viewing the contents of the website whicj wouldnt make this an accessible guide, another limitation of my website is the lack of images on the site as I had wanted the user to be able to add the image when they was creating the boss as there would be no point of adding Images for the bosses I created but not allow users to so I decided to not add any as I was not sure on how I could add the feature that would allow for users to upload images.
