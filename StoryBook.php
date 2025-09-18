<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Storybook</title>
</head>
<body> 
    <h1>PHP String Manipulation</h1>
<?php

header("Content-Type: text/html; charset=UTF-8");

$chapter1 = "davao city's mayor rodrigo duterte became the philippines' 16th president.";
$chapter1 = ucfirst($chapter1); 

$chapter2 = "his leadership style was tough but focused on change.";
$chapter2 = ucwords($chapter2); 

$drug_war = "Duterte's controversial war on drugs dominated his early presidency.";
$drug_war = strtoupper($drug_war);

$division = "many opposed his methods, but others supported him.";
$division = str_repeat($division, 2); 

$economy = "under duterte's administration, the country saw notable economic growth.";
$economy_search = substr($economy, 0, 10);

$relations = "he reoriented the philippines' foreign policy, strengthening ties with china.";
$relation_position = strpos($relations, "china"); 

$projects = "build, build, build - his flagship infrastructure program.";
$projects = strchr($projects, "build");

$challenges = "his presidency was not without challenges, especially with the covid-19 pandemic.";
$challenges = strtolower($challenges);


$military = "duterte also strengthened the philippines' defense forces.";
$military = trim($military);

$end_road = "after 6 years, duterte's presidency concluded.";
$end_road = str_replace("6", "six", $end_road);


$epilogue = "duterte's legacy is complex, with both support and criticism.";
$epilogue = strtoupper($epilogue); 

header("Content-Type: text/html; charset=UTF-8");

$chapter1 = "Rodrigo Duterte, known as the 'Punisher' of Philippine politics, rose from humble beginnings in Davao City to become the 16th President of the Philippines. A former mayor of Davao City, he was known for his no-nonsense, tough approach to governance. His political journey was defined by his ability to bring both reform and stability to his city, which was once notorious for crime. His rise to power was marked by his populist rhetoric, appealing to the masses who were tired of traditional politics and corruption.";
$chapter1 = ucfirst($chapter1); // Capitalize the first letter of the sentence

// **Chapter 2: His Leadership Style**
$chapter2 = "Duterte's leadership style was unique in the Philippine political landscape. He embraced a strong, authoritative approach, often bypassing bureaucratic red tape to get things done. His leadership was characterized by pragmatism and an unwavering commitment to fighting corruption. He famously declared that he would rather be a dictator if it meant achieving the reforms the country needed. His blunt and often controversial statements became a hallmark of his presidency, endearing him to many while alienating others.";
$chapter2 = ucwords($chapter2); // Capitalize the first letter of each word

// **Chapter 3: The War on Drugs**
$drug_war = "The War on Drugs became Duterte's flagship program, both praised and condemned worldwide. His aggressive approach, often involving extrajudicial killings of drug dealers and addicts, led to both domestic support and international outrage. Duterte framed the war as necessary to cleanse the country of the rampant drug trade, which he argued was destroying Filipino families. However, human rights groups and Western governments criticized his methods, calling them barbaric and in violation of international law. Despite the criticism, he remained steadfast, declaring that the drug problem was one of the biggest threats to national security.";
$drug_war = strtoupper($drug_war); // Convert the sentence to uppercase

// **Chapter 4: A Nation Divided**
$division = "Duterte's policies, especially the war on drugs, created a divided nation. While his supporters hailed him as a hero for confronting the drug problem head-on, his opponents saw him as a tyrant, accusing him of authoritarianism. The stark contrast between his supporters and detractors often sparked heated debates in the media and on social media platforms. Duterte's rhetoric fueled this division, often using derogatory language to attack his critics, including journalists, human rights activists, and politicians. Despite the division, his popularity remained high, driven by the large base of Filipinos who appreciated his efforts to clean up the country.";
$division = str_repeat($division, 2); // Repeat the idea of division for emphasis

// **Chapter 5: The Economic Growth**
$economy = "Under Duterte's leadership, the Philippines experienced significant economic growth. The government's infrastructure program, 'Build, Build, Build,' led to the construction of new roads, bridges, and airports across the country. Duterte's focus on economic development also included improving the ease of doing business in the Philippines. Foreign investments increased, and the country was praised for its efforts in maintaining strong economic growth despite global challenges. However, critics argued that the benefits of this growth were not evenly distributed, with poverty and inequality still prevalent in many parts of the country.";
$economy_search = substr($economy, 0, 10); // Extract the word "under"

// **Chapter 6: International Relations**
$relations = "Duterte's foreign policy was a marked departure from his predecessors. He reoriented the Philippines' foreign relations, pivoting away from traditional allies like the United States and toward China. Duterte’s decision to strengthen ties with China was controversial, given the ongoing South China Sea dispute. While China promised economic investments in the Philippines, many Filipinos felt that Duterte was compromising the country's territorial integrity for economic gain. His administration faced criticism for downplaying the Philippines’ claims in the South China Sea and favoring China’s interests.";
$relation_position = strpos($relations, "china"); // Finding the position of "china"

// **Chapter 7: Infrastructure Projects**
$projects = "One of the most visible aspects of Duterte’s administration was his infrastructure program, 'Build, Build, Build.' The initiative focused on modernizing the country’s infrastructure to address the growing demands of a rapidly developing nation. New highways, airports, and railways were constructed, providing millions of Filipinos with better access to jobs and education. However, the program also faced criticisms for delays, cost overruns, and corruption allegations. Despite these challenges, 'Build, Build, Build' was hailed as one of Duterte’s greatest achievements.";
$projects = strchr($projects, "build"); // Finding where the word "build" starts

// **Chapter 8: Controversies and Challenges**
$challenges = "Duterte’s presidency was fraught with challenges, both internal and external. One of the biggest challenges was the COVID-19 pandemic, which severely impacted the Philippine economy and healthcare system. Duterte's handling of the crisis was met with mixed reviews. Some praised his quick implementation of quarantine measures, while others criticized his administration for the lack of preparedness and transparency. Additionally, Duterte’s authoritarian tendencies were a constant source of concern, with many fearing that his control over the government could undermine democratic institutions.";
$challenges = strtolower($challenges); // Lowercase the sentence for a calmer tone

// **Chapter 9: Strengthening the Military**
$military = "Duterte also strengthened the Philippine military, especially in the face of rising threats from local terrorist groups and insurgencies. His administration allocated more funds to the military and police, resulting in a significant increase in defense capabilities. Duterte’s declaration of martial law in Mindanao to fight ISIS-linked militants was controversial, but it was justified by his government as a necessary step to ensure national security. His focus on counterterrorism became a defining feature of his presidency, further solidifying his image as a strongman.";
$military = trim($military); // Clean up any extra spaces (if any)

// **Chapter 10: The End of the Road**
$end_road = "After six years in office, Duterte's presidency came to an end in 2022. His administration was marked by both achievements and controversies. As he left office, Duterte remained a polarizing figure in Philippine politics, admired by his supporters for his tough stance on crime and corruption, but criticized by his detractors for his authoritarian methods. Despite the criticisms, Duterte's influence on Philippine politics cannot be denied, as his legacy continues to shape the country's future.";
$end_road = str_replace("6", "six", $end_road); // Replace the numeric "6" with the word "six"

// **Epilogue: A Legacy**
$epilogue = "Duterte's legacy is complex. He was a man who challenged the status quo, and his presidency reshaped Philippine society in ways both positive and negative. While he may not have completely eradicated the country's problems, he left a lasting mark on the nation. Whether viewed as a hero or a villain, Duterte’s legacy will continue to provoke discussion for years to come.";
$epilogue = strtoupper($epilogue); // Dramatic ending in uppercase

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Duterte's Legacy - Storybook</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>Duterte's Legacy</h1>
        </header>

        <main>
            <section class="chapter">
                <h2>Chapter 1: The Rise of Duterte</h2>
                <p><?php echo $chapter1; ?></p>
            </section>

            <section class="chapter">
                <h2>Chapter 2: His Leadership Style</h2>
                <p><?php echo $chapter2; ?></p>
            </section>

            <section class="chapter">
                <h2>Chapter 3: The War on Drugs</h2>
                <p><?php echo $drug_war; ?></p>
            </section>

            <section class="chapter">
                <h2>Chapter 4: A Nation Divided</h2>
                <p><?php echo $division; ?></p>
            </section>

            <section class="chapter">
                <h2>Chapter 5: The Economic Growth</h2>
                <p><?php echo "Searching for: " . $economy_search; ?></p>
                <p><?php echo $economy; ?></p>
            </section>

            <section class="chapter">
                <h2>Chapter 6: International Relations</h2>
                <p><?php echo "China was mentioned at position: " . $relation_position; ?></p>
                <p><?php echo $relations; ?></p>
            </section>

            <section class="chapter">

</body>
</html>
