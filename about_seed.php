<?php
/**
 * Starter content for About PYM. Inserted ONCE, only when the about_topics table is first created.
 * Everything here can be edited, re-ordered, unpublished or deleted by an administrator on the website.
 * Markup used in "content":  ## heading | ### subheading | - bullet | 1. step | > prayer/response line
 *                            !! important reminder | ?? to be confirmed by administrators | ~ source line | **bold**
 * Prayer and response texts follow the Roman Missal, Third Typical Edition (English).
 * Nothing here states an MQAP-specific rule as official: those parts are marked for administrator confirmation.
 */
if (!function_exists('about_L')) {
function about_L() { return implode("\n", func_get_args()); }
}
function about_SRC() { return "~ Sources: General Instruction of the Roman Missal (GIRM); Roman Missal, Third Typical Edition. MQAP-specific procedures are to be confirmed by the PYM administrators."; }

function about_M($title, $grp, $summary, $photo, $purpose, $happens, $priest, $servers, $cong, $pym, $rem) {
    $c = about_L("## Meaning and Purpose", $purpose, "", "## What Happens", $happens, "", "## What the Priest Does", $priest, "",
           "## Altar Servers and Other Ministers", $servers, "", "## What the Congregation Does", $cong, "",
           "## What PYM Members Should Remember", $pym, "", "## Important Reminders", $rem, "", about_SRC());
    return ['part-of-mass', $grp, $title, $summary, $c, $photo];
}

function about_SV($title, $summary, $photo, $overview, $purpose, $resp, $before, $during, $after, $conduct, $remind, $tbc) {
    $c = about_L("## Ministry Overview", $overview, "", "## Purpose of the Role", $purpose, "", "## Responsibilities", $resp, "",
           "## Before Serving", $before, "", "## During Mass", $during, "", "## After Mass", $after, "",
           "## Proper Conduct and Behavior", $conduct, "", "## Important Reminders", $remind, "", "?? " . $tbc,
           "~ Sources: General Instruction of the Roman Missal (GIRM); Roman Missal; Lectionary for Mass (Introduction). MQAP-specific rules are set by the PYM administrators.");
    return ['serve', 'Serving Ministries', $title, $summary, $c, $photo];
}

function about_P($title, $grp, $summary, $text, $explain, $when, $remind) {
    $c = about_L("## Complete Prayer", $text, "", "## Explanation and Purpose", $explain, "", "## When It Is Used", $when, "", "## Important Reminders", $remind,
           "~ Source: Roman Missal, Third Typical Edition, and approved traditional Catholic prayer texts. Do not change the wording.");
    return ['memorize', $grp, $title, $summary, $c, ''];
}

$G1 = 'Introductory Rites'; $G2 = 'Liturgy of the Word'; $G3 = 'Liturgy of the Eucharist'; $G4 = 'Communion Rite'; $G5 = 'Concluding Rites';
$T = [];

/* =========================== PART OF MASS =========================== */
$T[] = about_M('Entrance Procession', $G1, 'How Mass begins as the priest and ministers enter the church during the entrance chant.', 'Priest and servers entering the church; the priest reverencing the altar.',
 "The Entrance Procession opens the celebration, gathers the faithful as one assembly and leads everyone into the mystery of the day or season. The entrance chant is sung while the priest and ministers go to the altar (GIRM 47).",
 about_L("1. The assembly stands and the entrance chant begins.", "2. The ministers process to the sanctuary, usually in this order: thurifer (if incense is used), crossbearer between two candle bearers, other servers and readers (a reader may carry the Book of the Gospels), and lastly the priest.", "3. On reaching the sanctuary the ministers reverence the altar.", "4. The priest kisses the altar and may incense it and the cross. The Book of the Gospels, if carried, is placed on the altar.", "5. The priest goes to the presidential chair.", "", "### Reverencing the Altar", "A profound bow (from the waist) is made to the altar. Ministers who are in procession do not genuflect, and those carrying the cross or candles bow their heads instead (GIRM 274-275)."),
 "Walks last, reverences the altar with a profound bow, kisses it, may incense the altar and cross, then goes to the chair (GIRM 49).",
 about_L("- The crossbearer holds the cross upright at the head of the procession; candle bearers carry candles at a steady height.", "- Everyone walks slowly, at an even pace, hands joined, eyes forward.", "- Servers go to their assigned places and remain standing."),
 about_L("- Stand and sing the entrance chant.", "- Sing together with the choir."),
 about_L("- Be vested and ready before the bell or the first note of the song.", "- Keep your place in the line and your pace with the person ahead of you.", "- Do not talk, wave or look around during the procession."),
 about_L("!! A procession is a prayer in motion: walk reverently.", "!! Genuflect only to the tabernacle when not in procession; bow to the altar when in procession."));

$T[] = about_M('Greeting', $G1, 'The priest greets the people and the Sign of the Cross begins the celebration.', 'Priest at the chair making the Sign of the Cross with the assembly.',
 "After the entrance chant the priest and the faithful make the Sign of the Cross. The greeting declares that the Lord is present in the gathered community (GIRM 50).",
 about_L("1. All make the Sign of the Cross as the priest says the words.", "2. The priest greets the people with one of the greetings of the Missal.", "3. The people answer."),
 "Stands at the chair and leads the Sign of the Cross, then gives the greeting with hands extended.",
 "Servers stand at their places, hands joined, facing the altar or the assembly as directed, and make the Sign of the Cross with the people.",
 about_L("> Priest: In the name of the Father, and of the Son, and of the Holy Spirit.", "> All: Amen.", "> Priest: The grace of our Lord Jesus Christ, and the love of God, and the communion of the Holy Spirit be with you all.", "> All: And with your spirit."),
 about_L("- Make a slow, full Sign of the Cross.", "- Answer loudly and clearly together with the assembly."),
 "!! The response \"And with your spirit\" is memorized by every server (see Things to Memorize).");

$T[] = about_M('Sign of the Cross', $G1, 'The first prayer of the Mass and of every Christian prayer.', 'A server making the Sign of the Cross.',
 "The Sign of the Cross professes faith in the Holy Trinity and places the whole celebration under the name of God.",
 "The priest says the words and everyone makes the sign on themselves: forehead, chest, left shoulder, right shoulder.",
 "Faces the people and makes the Sign of the Cross while saying the words.",
 "Servers join in with hands properly placed; the right hand is used.",
 about_L("> In the name of the Father, and of the Son, and of the Holy Spirit.", "> Amen."),
 about_L("- Use an open right hand and make the sign unhurried.", "- Say the words silently or aloud with the priest as the assembly does."),
 "!! A careless sign is not a sign at all. Make it slowly and with faith.");

$T[] = about_M('Penitential Act', $G1, 'We acknowledge our sins and ask God for mercy before celebrating the sacred mysteries.', 'Assembly bowing during the Penitential Act.',
 "Before celebrating the sacred mysteries the community calls to mind its sins and asks God's mercy (GIRM 51). It does not have the sacramental effect of Confession.",
 about_L("1. The priest invites everyone to recall their sins in a moment of silence.", "2. All say the Confiteor (Form A), or the priest and people use Form B or C, or the Rite of Blessing and Sprinkling of Holy Water is used on Sundays.", "3. The priest prays the absolution and all answer Amen."),
 "Invites the people to repent, prays the absolution with hands extended, and may lead Form C invocations.",
 "Servers stand with hands joined, bow the head slightly, and strike the breast at the words \"through my fault\".",
 about_L("> I confess to almighty God and to you, my brothers and sisters, that I have greatly sinned, in my thoughts and in my words, in what I have done and in what I have failed to do,", "> (striking the breast) through my fault, through my fault, through my most grievous fault;", "> therefore I ask blessed Mary ever-Virgin, all the Angels and Saints, and you, my brothers and sisters, to pray for me to the Lord our God.", "> Priest: May almighty God have mercy on us, forgive us our sins, and bring us to everlasting life.", "> All: Amen."),
 about_L("- Keep the moment of silence and examine your heart.", "- Strike the breast three times, once at each \"through my fault\"."),
 "!! Do not rush the silence. This is a real prayer for forgiveness.");

$T[] = about_M('Kyrie', $G1, 'A short chant in which we cry out to the Lord for mercy.', 'The choir or assembly singing the Kyrie.',
 "The Kyrie is an acclamation by which the faithful praise the Lord and implore his mercy (GIRM 52). It is omitted when the Penitential Act used Form C, which already contains invocations.",
 "The Kyrie is sung or said, two times each: Lord, Christ, Lord.",
 "Stands at the chair and listens, joining in the prayer.",
 "Servers remain standing, hands joined.",
 about_L("> Lord, have mercy.", "> Lord, have mercy.", "> Christ, have mercy.", "> Christ, have mercy.", "> Lord, have mercy.", "> Lord, have mercy."),
 "Sing or recite the invocations together.",
 "- Know the English text and the Greek name \"Kyrie eleison\".",
 "!! The Kyrie is addressed to Christ our Lord: say it with reverence.");

$T[] = about_M('Gloria', $G1, 'An ancient hymn of praise sung on Sundays outside Advent and Lent, and on solemnities and feasts.', 'Assembly singing the Gloria with the altar in view.',
 "The Gloria is an ancient hymn by which the Church praises and entreats God and the Lamb (GIRM 53). It is sung on Sundays outside Advent and Lent, on solemnities and feasts, and on special occasions.",
 "The priest (or cantor) intones the first words; the assembly continues the hymn.",
 "Intones the hymn \"Glory to God in the highest\" with hands extended, then joins the assembly.",
 "Servers stand, hands joined, and may bow the head at the name of Jesus.",
 about_L("> Glory to God in the highest, and on earth peace to people of good will.", "> We praise you, we bless you, we adore you, we glorify you, we give you thanks for your great glory, Lord God, heavenly King, O God, almighty Father.", "> Lord Jesus Christ, Only Begotten Son, Lord God, Lamb of God, Son of the Father, you take away the sins of the world, have mercy on us; you take away the sins of the world, receive our prayer; you are seated at the right hand of the Father, have mercy on us.", "> For you alone are the Holy One, you alone are the Lord, you alone are the Most High, Jesus Christ, with the Holy Spirit, in the glory of God the Father. Amen."),
 "Sing or say the hymn together; bow the head at the Holy Name.",
 "- Know when the Gloria is not said (Advent, Lent, weekdays).",
 "!! Check the liturgical season before Mass so you are not surprised.");

$T[] = about_M('Collect or Opening Prayer', $G1, 'The priest gathers the prayers of all and concludes the Introductory Rites.', 'Priest with hands extended praying the Collect.',
 "The Collect \"collects\" the intentions of the assembly and expresses the character of the celebration (GIRM 54).",
 about_L("1. The priest says \"Let us pray.\"", "2. All pray silently for a brief moment.", "3. The priest prays the Collect with hands extended.", "4. All respond Amen."),
 "Invites the prayer, keeps a moment of silence, prays the Collect aloud.",
 "The server holding the Missal (if any) presents it at the chair and holds it open and steady.",
 about_L("> Priest: Let us pray.", "> (silence)", "> All: Amen."),
 "Stand and offer your own intention during the silence.",
 about_L("- Hold the book (if assigned) still, at a height the priest can read.", "- After the Amen all sit for the First Reading."),
 "!! Do not move around during the silence.");

$T[] = about_M('First Reading', $G2, 'Usually from the Old Testament; the first proclamation of God\'s Word at Mass.', 'Reader at the ambo proclaiming the First Reading.',
 "In the readings the table of God's Word is spread for the faithful (GIRM 55). The First Reading is normally from the Old Testament (or Acts in Easter Time).",
 about_L("1. The assembly sits.", "2. The reader goes to the ambo, bows to the altar and proclaims the reading from the Lectionary.", "3. The reader ends with the acclamation and the people respond."),
 "Sits at the chair and listens attentively with the people.",
 "Servers sit quietly. The reader (a PYM member or parishioner) proclaims the text slowly and clearly.",
 about_L("> Reader: The word of the Lord.", "> All: Thanks be to God."),
 "Sit, listen and let the Word speak to you.",
 about_L("- Do not read along with the pew missal if it distracts from listening.", "- Keep still; do not stand or move noisily."),
 "!! The Word of God is proclaimed, not performed: reverent tone, steady pace.");

$T[] = about_M('Responsorial Psalm', $G2, 'The sung response to the First Reading.', 'Psalmist at the ambo or cantor stand.',
 "The Responsorial Psalm is an integral part of the Liturgy of the Word and helps meditation on the First Reading (GIRM 61).",
 about_L("1. The psalmist (or cantor) sings or recites the verses from the ambo or another suitable place.", "2. The assembly responds with the refrain after each verse."),
 "Sits and joins in the response.",
 "Servers sit, listen and respond with the people.",
 "Respond with the refrain given by the psalmist after every verse.",
 "Sing or say the refrain together with the cantor; listen attentively to the verses.",
 "- Know the refrain before the verses begin.",
 "!! The refrain is the people's prayer; do not hold back.");

$T[] = about_M('Second Reading', $G2, 'A reading from the New Testament letters or the Book of Revelation on Sundays and solemnities.', 'Reader at the ambo proclaiming the Second Reading.',
 "On Sundays and solemnities a second reading, usually from the apostolic letters, is proclaimed.",
 "The reader goes to the ambo, bows to the altar, proclaims the reading from the Lectionary, and the people respond.",
 "Sits and listens.",
 "The reader proclaims; servers sit quietly.",
 about_L("> Reader: The word of the Lord.", "> All: Thanks be to God."),
 "Sit and listen; the Second Reading may speak directly to the community.",
 "- Learn to listen to two readings and a psalm in a single sitting.",
 "!! Keep silence between readings.");

$T[] = about_M('Gospel Acclamation', $G2, 'The assembly stands to greet the Lord who is about to speak in the Gospel.', 'Assembly standing for the Gospel Acclamation.',
 "The Alleluia (or, in Lent, another acclamation) welcomes the Lord who speaks to us in the Gospel (GIRM 62).",
 about_L("1. All stand.", "2. The cantor sings the Alleluia and the people repeat it; the cantor sings the verse and the people repeat the Alleluia.", "3. In Lent a different acclamation is sung, such as \"Praise to you, Lord Jesus Christ, King of endless glory.\""),
 "Stands, may add incense to the thurible if incense is used, and prepares to proclaim the Gospel.",
 "Servers stand; the thurifer, if incense is used, brings the thurible and candle bearers take their candles.",
 about_L("> All: Alleluia, Alleluia, Alleluia.", "> (Lent) Praise to you, Lord Jesus Christ, King of endless glory!"),
 "Stand and sing the acclamation.",
 "- Know that the Alleluia is not sung in Lent.",
 "!! Stand together promptly when the Alleluia begins.");

$T[] = about_M('Gospel Procession', $G2, 'The Book of the Gospels is carried in honor to the ambo.', 'Priest or deacon carrying the Book of the Gospels with candle bearers.',
 "The Gospel is the high point of the Liturgy of the Word. The ministers accompany the Gospel in honor (GIRM 133).",
 about_L("1. If the Book of the Gospels was on the altar, the priest or deacon takes it.", "2. Candle bearers (and thurifer, if incense is used) lead the way to the ambo.", "3. The book is placed on the ambo and the candle bearers stand at either side."),
 "Takes the Book of the Gospels (or goes to the ambo if the Lectionary is used) and bows to the altar; may incense the book.",
 "Candle bearers walk beside or ahead holding candles upright and steady, and stand on either side of the ambo.",
 "Stand and face the ambo; sing the acclamation.",
 about_L("- Walk smoothly, in step with the other candle bearer.", "- Hold the candles at the same height, not tilted."),
 "!! Never turn your back to the Gospel book during the procession.");

$T[] = about_M('Gospel Reading', $G2, 'The proclamation of the Good News of Jesus Christ.', 'Priest or deacon proclaiming the Gospel at the ambo.',
 "In the Gospel Christ himself speaks to his people. The faithful stand and give special honor to the reading.",
 about_L("1. Dialogue: the Lord be with you.", "2. \"A reading from the holy Gospel according to N.\" All make a small Sign of the Cross on forehead, lips and heart.", "3. The Gospel is proclaimed.", "4. \"The Gospel of the Lord.\" The priest or deacon kisses the book."),
 "Proclaims the Gospel, kisses the book and says quietly, \"Through the words of the Gospel may our sins be wiped away.\"",
 "Candle bearers stand at the sides of the ambo, candles upright, until the Gospel ends, then return the candles to their place.",
 about_L("> Priest or Deacon: The Lord be with you.", "> All: And with your spirit.", "> Priest or Deacon: A reading from the holy Gospel according to N.", "> All: Glory to you, O Lord.", "> Priest or Deacon: The Gospel of the Lord.", "> All: Praise to you, Lord Jesus Christ."),
 "Stand; make a small cross on forehead, lips and heart.",
 "- Learn to make the small sign of the cross at the correct moment.",
 "!! Remain standing until the priest says Let us sit or the homily starts.");

$T[] = about_M('Homily', $G2, 'The priest explains the readings and applies them to daily life.', 'Priest delivering the homily from the ambo or chair.',
 "The homily is part of the liturgy and is strongly recommended as necessary for nourishing the Christian life (GIRM 65). It is given by the priest or deacon.",
 "The priest preaches while the assembly sits and listens.",
 "Explains the readings and applies them to our life.",
 "Servers sit quietly at their places.",
 "Sit and listen attentively; a moment of silence follows.",
 about_L("- Keep still, do not talk, use your phone or doze.", "- Remember one point from the homily to apply in the week."),
 "!! Silence after the homily gives time to let the Word take root.");

$T[] = about_M('Profession of Faith', $G2, 'On Sundays and solemnities the assembly professes the faith of the Church in the Creed.', 'Assembly standing to profess the Creed.',
 "The Creed gathers the faithful to respond to the Word and to call to mind the great mysteries of faith before the Eucharist is celebrated (GIRM 67).",
 "All stand and recite the Nicene Creed (or the Apostles' Creed, especially in Lent and Easter). All bow at the words about the Incarnation.",
 "Stands at the chair and joins the people.",
 "Servers stand with hands joined and bow at the words \"and by the Holy Spirit was incarnate of the Virgin Mary, and became man\".",
 about_L("> I believe in one God, the Father almighty, maker of heaven and earth, of all things visible and invisible.", "> I believe in one Lord Jesus Christ, the Only Begotten Son of God, born of the Father before all ages. God from God, Light from Light, true God from true God, begotten, not made, consubstantial with the Father; through him all things were made. For us men and for our salvation he came down from heaven,", "> (bow) and by the Holy Spirit was incarnate of the Virgin Mary, and became man.", "> For our sake he was crucified under Pontius Pilate, he suffered death and was buried, and rose again on the third day in accordance with the Scriptures. He ascended into heaven and is seated at the right hand of the Father. He will come again in glory to judge the living and the dead and his kingdom will have no end.", "> I believe in the Holy Spirit, the Lord, the giver of life, who proceeds from the Father and the Son, who with the Father and the Son is adored and glorified, who has spoken through the prophets.", "> I believe in one, holy, catholic and apostolic Church. I confess one Baptism for the forgiveness of sins and I look forward to the resurrection of the dead and the life of the world to come. Amen."),
 "Say the Creed together, clearly and slowly; bow at the Incarnation.",
 "- Memorize both the Nicene and Apostles' Creed.",
 "!! Do not mumble the Creed. It is the faith we profess together.");

$T[] = about_M('Prayer of the Faithful', $G2, 'The universal prayer in which the people pray for the Church, the world and those in need.', 'Reader at the ambo leading the intentions.',
 "In the Universal Prayer the people exercise their priestly function and pray for all (GIRM 69). The usual order is: the Church, public authorities and the salvation of the world, those burdened by difficulties, and the local community.",
 about_L("1. The priest invites the people to pray.", "2. A reader or commentator reads the intentions one by one.", "3. The people respond to each, and the priest concludes with a prayer."),
 "Introduces and concludes the prayers with hands extended.",
 "A reader or commentator announces the intentions from the ambo. Servers stand, hands joined.",
 about_L("> Reader: (announces the intention)", "> All: Lord, hear our prayer. (or the response announced)"),
 "Stand and respond clearly to each petition.",
 "- Know the response announced before the intentions begin.",
 "!! The response is announced before the intentions start. Listen for it.");

$T[] = about_M('Preparation of the Altar', $G3, 'The altar is made ready for the Eucharistic sacrifice.', 'The altar with corporal, chalice, purificator and Missal in place.',
 "The altar is the center of thanksgiving of the Eucharist (GIRM 73). After the Prayer of the Faithful, the altar is prepared: the corporal, purificator, chalice and Missal are placed on it.",
 about_L("1. While the offertory song begins, the ministers bring the corporal, purificator, chalice and Missal to the altar.", "2. The altar cloth is already on the altar; candles are lit and the cross is visible.", "3. Only what is needed for Mass is placed on the altar."),
 "Receives the gifts at the altar, places the chalice and paten on the corporal and arranges them.",
 about_L("- Servers prepare the credence table before Mass with the chalice, purificator, corporal, ciborium or hosts, cruets (water and wine), lavabo dish and towel, and the Missal stand.", "- At the preparation of the gifts they bring items to the altar as assigned and place them at the priest's side.", "- Handle the vessels reverently, using both hands where appropriate."),
 "Sit during the offertory song and prepare to bring up the gifts.",
 about_L("- Learn the exact objects and where each belongs on the altar and credence table.", "- Never touch a consecrated vessel unless assigned and instructed."),
 about_L("!! Check that wine, water and hosts are present before Mass starts.", "!! The arrangement must be the same every time; follow the diagram your coordinator gives."),
 );

$T[] = about_M('Preparation of the Gifts', $G3, 'Bread and wine are brought to the altar and offered to God.', 'Servers and parishioners bringing the gifts to the priest.',
 "Bread and wine become the Body and Blood of Christ. The faithful may also bring gifts for the Church and the poor (GIRM 73).",
 about_L("1. The offertory song begins.", "2. The gifts of bread and wine (and the collection) are carried in procession to the priest.", "3. The priest prepares the chalice with wine and a little water."),
 "Receives the gifts; places the bread and wine on the altar; says the prayers quietly or aloud.",
 about_L("- Servers accompany the procession, take the gifts from the faithful and hand them to the priest.", "- They bring the wine and water cruets to the altar."),
 "Sit and sing the offertory song; those chosen carry the gifts.",
 "- Walk slowly, hold vessels securely, give each item with both hands.",
 "!! Never carry a vessel carelessly; any spill or drop is irreverent.");

$T[] = about_M('Presentation of Bread and Wine', $G3, 'The priest presents the bread and wine and washes his hands.', 'Priest saying the blessing over the bread and wine and washing his hands.',
 "The priest offers the bread and wine to God with prayers of blessing, and washes his hands as a sign of the desire for inner purification (GIRM 76).",
 about_L("1. The priest raises the paten with the host and says the blessing.", "2. He pours wine and a little water into the chalice, and raises it with the blessing.", "3. He bows and prays quietly, may incense the gifts, the cross and the altar.", "4. He washes his hands (Lavabo).", "5. He invites the people to pray and the people respond."),
 "Says the blessing prayers (aloud when there is no song), washes his hands, and invites the people to pray.",
 about_L("- Server brings the water cruet and the lavabo dish and towel; pours water over the priest's fingers and hands him the towel.", "- Thurifer incenses the priest and people if incense is used.", "- Servers stand and respond with the people."),
 about_L("> Priest: Blessed are you, Lord God of all creation, for through your goodness we have received the bread we offer you: fruit of the earth and work of human hands, it will become for us the bread of life.", "> All: Blessed be God for ever.", "> Priest: Blessed are you, Lord God of all creation, for through your goodness we have received the wine we offer you: fruit of the vine and work of human hands, it will become our spiritual drink.", "> All: Blessed be God for ever.", "> Priest: Pray, brethren (brothers and sisters), that my sacrifice and yours may be acceptable to God, the almighty Father.", "> All: May the Lord accept the sacrifice at your hands for the praise and glory of his name, for our good and the good of all his holy Church."),
 "Stand when invited and give the responses together.",
 "- Know the exact responses by heart.",
 "!! Pour water slowly; the dish catches the water, not the vestments.");

$T[] = about_M('Prayer over the Offerings', $G3, 'The priest sums up the offertory in a prayer and the Eucharistic Prayer begins.', 'Priest with hands extended praying over the offerings.',
 "The Prayer over the Offerings concludes the preparation of the gifts and prepares for the Eucharistic Prayer (GIRM 77).",
 "The priest prays aloud with hands extended; all answer Amen.",
 "Prays the prayer over the gifts, then begins the Preface dialogue.",
 "Servers stand, hands joined.",
 about_L("> Priest: ... through Christ our Lord.", "> All: Amen."),
 "Stand and say the Amen.",
 "- Remain standing and attentive.",
 "!! The Amen belongs to the whole assembly.");

$T[] = about_M('Preface', $G3, 'The opening dialogue of the Eucharistic Prayer: an invitation to give thanks.', 'Priest with hands extended at the Preface dialogue.',
 "The Preface begins the Eucharistic Prayer with the call to lift up our hearts and give thanks to God (GIRM 78).",
 "The priest and the people exchange the Preface dialogue and the priest sings or says the Preface.",
 "Extends his hands and leads the dialogue.",
 "Servers stand, hands joined, ready for the Sanctus.",
 about_L("> Priest: The Lord be with you.", "> All: And with your spirit.", "> Priest: Lift up your hearts.", "> All: We lift them up to the Lord.", "> Priest: Let us give thanks to the Lord our God.", "> All: It is right and just."),
 "Stand and respond together.",
 "- Know the four exchanges perfectly.",
 "!! Stay attentive: the Eucharistic Prayer is about to begin. Follow the posture your coordinator teaches for your parish.");

$T[] = about_M('Holy, Holy, Holy', $G3, 'The Sanctus: the whole Church joins the angels in praising God.', 'Assembly kneeling after the Sanctus.',
 "In the Sanctus the whole assembly joins the heavenly powers in praising God (GIRM 79b).",
 "The priest and the people sing or say the Sanctus together. After it, the assembly kneels (in the Philippines).",
 "Joins the assembly, then continues the Eucharistic Prayer.",
 "Servers stand for the Sanctus, then kneel at their places on the altar steps or as directed.",
 about_L("> Holy, Holy, Holy Lord God of hosts. Heaven and earth are full of your glory. Hosanna in the highest.", "> Blessed is he who comes in the name of the Lord. Hosanna in the highest."),
 "Sing or say together, then kneel.",
 "- Kneel together and promptly after the Sanctus.",
 "!! The posture after the Sanctus follows the norms of the Philippine Church; confirm local practice.");

$T[] = about_M('Eucharistic Prayer', $G3, 'The center and summit of the entire celebration.', 'Priest at the altar praying the Eucharistic Prayer.',
 "The Eucharistic Prayer is the center and summit of the entire celebration (GIRM 78). The Church thanks God and offers the sacrifice of Christ.",
 "The priest prays one of the Eucharistic Prayers aloud. It includes the epiclesis (the calling down of the Holy Spirit), the institution narrative, anamnesis, offering and intercessions.",
 "Alone proclaims the prayer in the name of the whole assembly, with hands extended and then joined or imposed over the gifts.",
 about_L("- A server may ring the bell once at the epiclesis when the priest places his hands over the gifts.", "- Servers kneel, hands joined, eyes on the altar."),
 "Kneel in silence, listen and unite your heart to the priest.",
 "- Keep still, no talking or looking around.",
 "!! The bell is a signal to call attention; its use follows local custom. ?? MQAP bell practice to be confirmed by administrators.");

$T[] = about_M('Consecration', $G3, 'The bread and wine become the Body and Blood of Christ.', 'The elevation of the Host and the Chalice.',
 "By the words of Christ and the action of the Holy Spirit the bread and wine become the Body and Blood of Christ (GIRM 79d).",
 about_L("1. The priest takes the bread and says the words of institution.", "2. He genuflects and elevates the Host.", "3. He then takes the chalice, says the words and genuflects.", "4. He elevates the Chalice and genuflects again."),
 "Speaks the words of Christ, genuflects after each elevation (GIRM 274).",
 "According to local custom, the server may ring the bell a little before the Consecration and at each elevation (GIRM 150). Servers kneel and look at the Host and Chalice with reverence.",
 "Kneel in silent adoration; look at the Host and Chalice with faith.",
 "- Be ready for the bell and ring it clearly but not loudly.",
 "!! No movement, no talking. This is the holiest moment of the Mass.");

$T[] = about_M('Memorial Acclamation', $G3, 'The people proclaim the mystery of faith.', 'Assembly kneeling and singing the Memorial Acclamation.',
 "After the consecration the priest says \"The mystery of faith\" and the people respond with an acclamation of faith (GIRM 151).",
 "The priest invites; the assembly answers with one of the approved acclamations.",
 "Invites with the words \"The mystery of faith\".",
 "Servers remain kneeling and respond with the people.",
 about_L("> Priest: The mystery of faith.", "> All (option A): We proclaim your Death, O Lord, and profess your Resurrection until you come again.", "> All (option B): When we eat this Bread and drink this Cup, we proclaim your Death, O Lord, until you come again.", "> All (option C): Save us, Savior of the world, for by your Cross and Resurrection you have set us free."),
 "Kneel and respond with one of the acclamations.",
 "- Memorize all three forms.",
 "!! Listen to which form the choir or priest uses and follow.");

$T[] = about_M('Great Amen', $G3, 'The doxology and the assembly\'s sealing Amen.', 'Priest elevating the Host and Chalice at the doxology.',
 "The Eucharistic Prayer ends with a doxology, to which the people respond with the Great Amen, ratifying the whole prayer (GIRM 79h).",
 "The priest lifts the paten and chalice and sings the doxology. The people answer Amen.",
 "Elevates the paten with the host and the chalice while saying the doxology.",
 "Servers kneel until the Great Amen; some may stand if instructed.",
 about_L("> Priest: Through him, and with him, and in him, O God, almighty Father, in the unity of the Holy Spirit, all glory and honor is yours, for ever and ever.", "> All: Amen."),
 "Sing or say Amen firmly.",
 "- Say the Amen with conviction.",
 "!! This is the most important Amen of the Mass.");

$T[] = about_M('Lord\'s Prayer', $G4, 'The prayer Jesus taught us, with its embolism and doxology.', 'Assembly praying the Our Father with hands joined.',
 "In the Lord's Prayer we ask for daily bread and prepare ourselves to receive Communion (GIRM 81).",
 "All stand and say the Our Father, the priest adds the embolism, and the people say the doxology.",
 "Invites, prays with hands extended, then says the embolism.",
 "Servers stand, hands joined.",
 about_L("> Our Father, who art in heaven, hallowed be thy name; thy kingdom come, thy will be done on earth as it is in heaven.", "> Give us this day our daily bread, and forgive us our trespasses, as we forgive those who trespass against us; and lead us not into temptation, but deliver us from evil.", "> Priest: Deliver us, Lord, we pray, from every evil, graciously grant peace in our days, that, by the help of your mercy, we may be always free from sin and safe from all distress, as we await the blessed hope and the coming of our Savior, Jesus Christ.", "> All: For the kingdom, the power and the glory are yours now and for ever."),
 "Stand and pray together; no gestures unless the diocese permits.",
 "- Memorize the exact words.",
 "!! Do not hold hands unless that is the local custom; follow your coordinator.");

$T[] = about_M('Sign of Peace', $G4, 'We ask for peace and unity and offer a sign of peace to those near us.', 'Assembly exchanging the sign of peace.',
 "The Church asks for peace and unity for herself and for the whole human family, and the faithful express ecclesial communion and mutual charity (GIRM 82).",
 about_L("1. The priest prays for peace and says the greeting.", "2. The deacon or priest may say \"Let us offer each other the sign of peace.\"", "3. All exchange a sign of peace with those nearby."),
 "Prays for peace, gives the greeting of peace, and may give peace to the ministers.",
 "Servers exchange peace with those nearest to them in a calm and reverent way and do not leave the sanctuary.",
 about_L("> Priest: Lord Jesus Christ, who said to your Apostles, Peace I leave you, my peace I give you, look not on our sins, but on the faith of your Church, and graciously grant her peace and unity in accordance with your will. Who live and reign for ever and ever.", "> All: Amen.", "> Priest: The peace of the Lord be with you always.", "> All: And with your spirit."),
 "Share a sign of peace with those near you, modestly and without leaving your place.",
 "- Keep the sign simple: a bow, a handshake or a nod.",
 "!! The sign of peace is not a time to chat; it is a rite of charity.");

$T[] = about_M('Breaking of the Bread', $G4, 'The priest breaks the host, a gesture that gave the whole Eucharistic action its name in apostolic times.', 'Priest breaking the Host over the paten.',
 "The breaking of the bread signifies that the many are made one in the one Bread of Life (GIRM 83).",
 "While the Lamb of God is sung, the priest breaks the host and places a particle in the chalice.",
 "Breaks the host and says quietly: \"May the mingling of the Body and Blood...\"",
 "Servers kneel or stand according to custom and keep still.",
 "No spoken response; the Agnus Dei accompanies the action.",
 "Pray in silence or sing the Lamb of God.",
 "- Remain in your place and pray.",
 "!! Do not leave the sanctuary until the priest has received Communion unless instructed.");

$T[] = about_M('Lamb of God', $G4, 'A litany of petition that accompanies the breaking of the bread.', 'Priest breaking the Host while the assembly sings the Lamb of God.',
 "The Agnus Dei accompanies the breaking of the bread. The invocation may be repeated until the action is finished (GIRM 83).",
 "The choir or cantor sings and the assembly responds. The last response is Grant us peace.",
 "Continues the breaking of the bread and prepares for Communion.",
 "Servers kneel in their places.",
 about_L("> Lamb of God, you take away the sins of the world, have mercy on us.", "> Lamb of God, you take away the sins of the world, have mercy on us.", "> Lamb of God, you take away the sins of the world, grant us peace."),
 "Sing or say together.",
 "- Know when the last petition changes to \"grant us peace\".",
 "!! Servers kneel until the priest genuflects after showing the Host.");

$T[] = about_M('Communion Procession', $G4, 'The faithful come forward to receive the Body and Blood of the Lord.', 'The communion procession in an orderly line.',
 "The Communion procession expresses the unity of the faithful, who come forward as a pilgrim people (GIRM 86).",
 about_L("1. The priest shows the Host: \"Behold the Lamb of God...\" and the people respond.", "2. The priest receives Communion.", "3. The communion song begins and the faithful form lines to approach the minister."),
 "Receives the Body and Blood of Christ and invites the faithful to receive Communion.",
 about_L("- Servers go to the credence and take the communion patens (if used).", "- They follow the minister and stay beside him or her."),
 "Walk in an orderly manner, hands joined or in the posture of reception.",
 about_L("- Do not rush. Keep a respectful distance.", "- Hold the paten under the chin of those receiving on the tongue (if used)."),
 about_L("> Priest: Behold the Lamb of God, behold him who takes away the sins of the world. Blessed are those called to the supper of the Lamb.", "> All: Lord, I am not worthy that you should enter under my roof, but only say the word and my soul shall be healed."));

$T[] = about_M('Distribution of Holy Communion', $G4, 'The faithful receive the Body and Blood of Christ.', 'The priest giving Holy Communion.',
 "Communion is the climax of the Mass, in which the faithful share in the sacrifice of Christ (GIRM 85-87).",
 about_L("1. The minister shows the host and says: \"The Body of Christ.\"", "2. The communicant answers \"Amen\" and receives on the tongue or in the hand.", "3. The chalice, when offered: \"The Blood of Christ.\" \"Amen.\""),
 "Distributes Communion and cleanses the vessels after Communion.",
 about_L("- Servers may hold a paten under the chin of each communicant (if instructed).", "- If a host falls, notify the priest immediately."),
 "Receive with reverence; those not able to receive may come forward with arms crossed for a blessing if the custom allows.",
 "- Keep your eyes on the minister, hold the paten steady.",
 about_L("> Minister: The Body of Christ.", "> Communicant: Amen.", "> Minister: The Blood of Christ.", "> Communicant: Amen."));

$T[] = about_M('Prayer after Communion', $G4, 'The priest completes the prayer of the people after Communion.', 'Priest praying the Prayer after Communion.',
 "After Communion the priest and faithful may pray silently for some time. The priest then says the Prayer after Communion, which concludes the Communion Rite (GIRM 89).",
 about_L("1. All stand and the priest says: \"Let us pray.\"", "2. A moment of silence.", "3. The priest says the Prayer."),
 "Stands at the chair or altar and prays with hands extended.",
 "Servers stand, hands joined; the book bearer holds the Missal.",
 about_L("> Priest: Let us pray.", "> (silence)", "> All: Amen."),
 "Stand and join the prayer; the silence is for thanksgiving.",
 "- Keep silence and give thanks.",
 "!! Take this moment for personal thanksgiving.");

$T[] = about_M('Announcements', $G5, 'Brief notices for the parish community.', 'Commentator or priest making announcements.',
 "Announcements are made, if necessary, after the Prayer after Communion (GIRM 90). They should be brief.",
 "A commentator or the priest reads the announcements; the assembly sits or stands as indicated.",
 "May give brief announcements to the people.",
 "A commentator reads announcements from the ambo or microphone, clearly and briefly.",
 "Listen attentively.",
 "- Be clear and brief.",
 "!! Announcements follow the Prayer after Communion.");

$T[] = about_M('Greeting and Final Blessing', $G5, 'The priest greets the people and blesses them.', 'Priest giving the final blessing with the Sign of the Cross.',
 "The final blessing sends the faithful out with God's grace to live what they have celebrated (GIRM 90).",
 "The priest greets the people, blesses them, and the people respond Amen.",
 "Extends his hands and says the blessing, ending with the Sign of the Cross.",
 "Servers stand with hands joined and make the Sign of the Cross.",
 about_L("> Priest: The Lord be with you.", "> All: And with your spirit.", "> Priest: May almighty God bless you, the Father, and the Son, and the Holy Spirit.", "> All: Amen."),
 "Stand and make the Sign of the Cross.",
 "- Do not leave before the blessing.",
 "!! Remain in your place until the blessing is finished.");

$T[] = about_M('Dismissal', $G5, 'The deacon or priest sends the faithful forth.', 'Priest or deacon giving the dismissal.',
 "By the dismissal the faithful are sent to do good works while praising and blessing the Lord (GIRM 90).",
 "The priest or deacon says one of the dismissal formulas and the people respond.",
 "Says the dismissal with hands joined.",
 "Servers stand ready for the recessional.",
 about_L("> Priest or Deacon: Go forth, the Mass is ended. (or: Go and announce the Gospel of the Lord. / Go in peace, glorifying the Lord by your life.)", "> All: Thanks be to God."),
 "Respond Thanks be to God and prepare for the recessional.",
 "- Know all three formulas.",
 "!! Sing or say the response firmly.");

$T[] = about_M('Recessional Procession', $G5, 'The priest and ministers leave the sanctuary.', 'Priest and ministers leaving the church.',
 "The recessional closes the celebration. The priest kisses the altar and the ministers leave in procession.",
 about_L("1. The priest kisses the altar and bows.", "2. The ministers make the proper reverence (profound bow) and walk out in the order they came in.", "3. The recessional song is sung."),
 "Kisses the altar, makes a profound bow, and leaves with the ministers.",
 "Crossbearer and candle bearers lead; others follow. Servers extinguish candles afterward as instructed.",
 "Sing the recessional song and remain until the priest has left.",
 "- Walk with the same reverence as at the entrance.",
 "!! Do not rush out; put away items carefully.");

/* =========================== SERVE =========================== */
$T[] = about_SV('Altar Servers', 'Those who assist the priest at the altar and help the liturgy flow with order and reverence.', 'Altar servers in procession and at the altar.',
 "Altar servers assist the priest and deacon at the altar and help the celebration run reverently and smoothly.",
 "To serve the priest and the assembly in prayer by taking care of the details of the liturgy, so that the faithful may worship without distraction.",
 about_L("- Carry the cross, candles, incense and book as assigned.", "- Prepare the credence table, the cruets, the lavabo and the Missal.", "- Bring the gifts, assist at the Lavabo and ring the bell at the proper times.", "- Help at Communion if asked (patens)."),
 about_L("- Arrive early and wash hands.", "- Vest properly: cassock and surplice or alb.", "- Check candles, charcoal and incense, cruets, hosts and the book."),
 about_L("1. Entrance Procession: lead in the assigned order.", "2. Liturgy of the Word: sit quietly; candle bearers escort the Gospel.", "3. Preparation of the altar and gifts: bring items to the altar.", "4. Eucharistic Prayer: kneel and ring the bell.", "5. Communion Rite: assist as assigned.", "6. Concluding procession: lead out."),
 about_L("- Return vessels to the credence table or sacristy.", "- Extinguish candles, put away books and vestments.", "- Report any problems to the coordinator."),
 about_L("- Be silent in the sanctuary and during the procession.", "- Do not chew gum or use a phone.", "- Be clean, neat and punctual."),
 "- Serve with love, humility and attention to detail.",
 "Specific MQAP rules (dress code, schedule, bell use, formation requirements) are to be confirmed by the administrators.");

$T[] = about_SV('Commentators', 'Those who guide the assembly with brief announcements and cues.', 'Commentator at the lectern with a microphone.',
 "The commentator offers brief explanations and instructions that help the congregation take part in the celebration.",
 "To guide the assembly clearly and prayerfully without drawing attention to himself or herself.",
 about_L("- Prepare announcements and assigned texts.", "- Speak clearly, loudly and at an even pace.", "- Use the microphone properly.", "- Read the Prayer of the Faithful if assigned."),
 about_L("- Read the texts ahead of time and ask about unfamiliar words.", "- Check the microphone.", "- Confirm cues with the priest and the choir."),
 about_L("- Stand at the lectern or ambo only when called.", "- Speak slowly, project your voice, look up occasionally.", "- Keep comments brief."),
 about_L("- Return texts to their place and turn off the microphone."),
 about_L("- Dress modestly and sit with the ministers.", "- Avoid improvising lengthy comments."),
 "- A commentator is a guide, not a performer.",
 "MQAP rules on who may serve as commentator and how long announcements may last are to be confirmed by the administrators.");

$T[] = about_SV('Readers', 'Those who proclaim the Word of God from the ambo.', 'Reader proclaiming from the ambo.',
 "The reader proclaims the readings, except the Gospel, from the Lectionary at the ambo.",
 "To help the people hear God's Word with understanding and love.",
 about_L("- Prepare the assigned reading well in advance.", "- Know the pronunciation of every word.", "- Proclaim loudly and with expression, not theatrically."),
 about_L("- Read the text several times and look up difficult words.", "- Mark the Lectionary correctly.", "- Check the book and the microphone."),
 about_L("- Go to the ambo with reverence, bow to the altar, pause, then begin.", "- Say \"A reading from...\" and proclaim slowly.", "- End with \"The word of the Lord.\" and pause for the response."),
 about_L("- Return to your seat and keep silent."),
 about_L("- Handle the Lectionary with respect.", "- Do not carry personal papers to the ambo."),
 "- The reader does not read the Gospel (reserved to the priest or deacon).",
 "MQAP rules on training and scheduling of readers are to be confirmed by the administrators.");

$T[] = about_SV('Choir', 'Those who lead sung prayer so the assembly can sing together.', 'Choir leading the singing.',
 "The choir leads and supports the singing of the congregation, never replacing the people's own participation.",
 "To lift the prayer of the assembly in song and foster active participation.",
 about_L("- Prepare songs well before Mass.", "- Sing with the assembly, not at them.", "- Respect the liturgical texts and seasons."),
 about_L("- Rehearse; arrive early to warm up and check instruments and sound.", "- Confirm the song list with the priest or coordinator."),
 about_L("- Sing the Entrance Chant, the Responsorial Psalm, the Gospel Acclamation, the Offertory, the Sanctus, Agnus Dei and Communion song as planned.", "- Stay silent when the priest speaks."),
 about_L("- Put away music and instruments; thank the priest and assistants."),
 about_L("- Be attentive to the liturgy, avoid chatting during Mass."),
 "- Choose songs that fit the liturgical season and the texts of the Mass.",
 "MQAP rules for song choices and rehearsal schedule are to be confirmed by the administrators.");

$T[] = about_SV('Psalmists', 'Those who sing or proclaim the Responsorial Psalm.', 'Psalmist at the ambo or cantor stand.',
 "The psalmist sings or recites the verses of the Responsorial Psalm and leads the people in the refrain.",
 "To help the assembly meditate on the Word of God through the psalm.",
 about_L("- Learn the psalm and refrain well.", "- Sing or proclaim clearly.", "- Lead the congregation in the response."),
 about_L("- Prepare the text and melody; confirm the Mass day's psalm.", "- Check the microphone."),
 about_L("- After the First Reading, go to the ambo or cantor stand.", "- Sing or say the verses and cue the refrain."),
 "- Return to your place quietly.",
 "- Be calm and prayerful in manner.",
 "- Know the psalm's meaning so your tone matches it.",
 "MQAP rules for psalmists are to be confirmed by the administrators.");

$T[] = about_SV('Collectors', 'Those who gather the offerings of the faithful during the Preparation of the Gifts.', 'Collectors taking up the collection.',
 "Collectors gather the offerings of the faithful and bring them to the altar with the gifts.",
 "To make the offering of the people part of the Mass in a reverent and orderly way.",
 about_L("- Pass the basket or collection bag courteously.", "- Keep the collection secure.", "- Bring it to the front with the gifts."),
 about_L("- Collect the baskets from the sacristy.", "- Agree with other collectors on aisles."),
 about_L("- At the Preparation of the Gifts, move quietly along the aisles.", "- After collecting, bring the offerings to the altar in procession if the custom is followed."),
 about_L("- Count the collection with an adult per parish rules and hand it to the parish office."),
 about_L("- Be polite, quiet and do not interrupt prayers.", "- Dress neatly."),
 "- Handle money with honesty and care.",
 "MQAP rules on collection handling and counting are to be confirmed by the administrators.");

/* =========================== THINGS TO MEMORIZE =========================== */
$C = 'Common Catholic Prayers';
$T[] = about_P('Sign of the Cross', $C, 'The basic prayer that begins and ends all Catholic prayer.', "> In the name of the Father, and of the Son, and of the Holy Spirit. Amen.", "It professes faith in the Holy Trinity and marks us as belonging to Christ.", "At the start and end of prayer, at the start of Mass and at blessings.", "- Make the sign slowly with the right hand.");
$T[] = about_P('Our Father', $C, 'The prayer taught by Jesus.', "> Our Father, who art in heaven, hallowed be thy name; thy kingdom come, thy will be done on earth as it is in heaven. Give us this day our daily bread, and forgive us our trespasses, as we forgive those who trespass against us; and lead us not into temptation, but deliver us from evil. Amen.", "Jesus gave us this prayer in Matthew 6 and Luke 11. It asks for God's kingdom, daily needs, forgiveness and protection.", "At Mass (Communion Rite), in the Rosary and in daily prayer.", "- Say it slowly and mean each phrase.");
$T[] = about_P('Hail Mary', $C, 'A greeting to Mary from the Gospel.', "> Hail Mary, full of grace, the Lord is with thee; blessed art thou amongst women, and blessed is the fruit of thy womb, Jesus. Holy Mary, Mother of God, pray for us sinners, now and at the hour of our death. Amen.", "It joins the greetings of the angel Gabriel and Elizabeth with a petition to Mary.", "In the Rosary, the Angelus and personal devotion.", "- Pray with attention rather than rushing.");
$T[] = about_P('Glory Be', $C, 'A short prayer of praise to the Holy Trinity.', "> Glory be to the Father, and to the Son, and to the Holy Spirit, as it was in the beginning, is now, and ever shall be, world without end. Amen.", "It praises the Trinity and ends psalms and decades of the Rosary.", "After the psalms, at the end of each decade of the Rosary.", "- Say it reverently.");
$T[] = about_P('Apostles\' Creed', $C, 'A summary of the Christian faith.', "> I believe in God, the Father almighty, Creator of heaven and earth, and in Jesus Christ, his only Son, our Lord, who was conceived by the Holy Spirit, born of the Virgin Mary, suffered under Pontius Pilate, was crucified, died and was buried; he descended into hell; on the third day he rose again from the dead; he ascended into heaven, and is seated at the right hand of God the Father almighty; from there he will come to judge the living and the dead.\n> I believe in the Holy Spirit, the holy catholic Church, the communion of saints, the forgiveness of sins, the resurrection of the body, and life everlasting. Amen.", "It is the ancient baptismal profession of faith handed on from the Apostles.", "At the start of the Rosary, in Lent and Easter at Mass, and in catechesis.", "- Know all twelve articles in order.");
$T[] = about_P('Act of Contrition', $C, 'A prayer of sorrow for sin.', "> O my God, I am heartily sorry for having offended Thee, and I detest all my sins, because of Thy just punishments, but most of all because they offend Thee, my God, who art all-good and deserving of all my love. I firmly resolve, with the help of Thy grace, to sin no more and to avoid the near occasions of sin. Amen.", "It expresses sorrow for sin and the resolve to change.", "In Confession and at night prayer.", "- The words of the priest's absolution are the sacrament; this prayer prepares the heart.");
$T[] = about_P('Angelus', $C, 'A prayer recalling the Incarnation, prayed morning, noon and evening.', "> V. The Angel of the Lord declared unto Mary.\n> R. And she conceived of the Holy Spirit.\n> Hail Mary...\n> V. Behold the handmaid of the Lord.\n> R. Be it done unto me according to thy word.\n> Hail Mary...\n> V. And the Word was made flesh.\n> R. And dwelt among us.\n> Hail Mary...\n> V. Pray for us, O holy Mother of God.\n> R. That we may be made worthy of the promises of Christ.\n> Let us pray. Pour forth, we beseech Thee, O Lord, Thy grace into our hearts; that we, to whom the Incarnation of Christ, Thy Son, was made known by the message of an angel, may by His Passion and Cross be brought to the glory of His Resurrection. Through the same Christ our Lord. Amen.", "It keeps the mystery of the Incarnation before us three times a day.", "At 6:00 am, 12:00 noon and 6:00 pm.", "- During Easter Time the Regina Caeli replaces the Angelus.");
$T[] = about_P('Prayer to Saint Michael', $C, 'A prayer for protection against evil.', "> Saint Michael the Archangel, defend us in battle. Be our protection against the wickedness and snares of the devil. May God rebuke him, we humbly pray; and do thou, O Prince of the heavenly host, by the power of God, cast into hell Satan and all the evil spirits who prowl about the world seeking the ruin of souls. Amen.", "We ask the archangel Michael to defend us from temptation and evil.", "After Mass in some parishes, in personal prayer.", "- Pray it with confidence in God's protection.");

$R = 'Responses During Holy Mass';
$T[] = about_P('Responses: Introductory Rites', $R, 'The responses from the Greeting to the Collect.', "### Greeting\n> Priest: The Lord be with you.\n> All: And with your spirit.\n\n### Penitential Act (absolution)\n> All: Amen.\n\n### Kyrie\n> Lord, have mercy. Christ, have mercy. Lord, have mercy.\n\n### Collect\n> All: Amen.", "These responses begin the Mass and unite the assembly.", "From the entrance chant to the Collect.", "- Respond together at a steady pace.");
$T[] = about_P('Responses: Liturgy of the Word', $R, 'The responses during the readings.', "### After each reading\n> Reader: The word of the Lord.\n> All: Thanks be to God.\n\n### Responsorial Psalm\n> All: (the refrain given by the cantor)", "They affirm that the Word of God has been received.", "After the First and Second Readings.", "- Listen for the refrain before the psalm begins.");
$T[] = about_P('Responses: Gospel Acclamation and Gospel', $R, 'What we say before and after the Gospel.', "### Acclamation\n> All: Alleluia, Alleluia, Alleluia. (Lent: Praise to you, Lord Jesus Christ, King of endless glory!)\n\n### Gospel\n> Priest: The Lord be with you.\n> All: And with your spirit.\n> Priest: A reading from the holy Gospel according to N.\n> All: Glory to you, O Lord.\n> Priest: The Gospel of the Lord.\n> All: Praise to you, Lord Jesus Christ.", "They honor Christ present in his Word.", "Immediately before and after the proclamation of the Gospel.", "- Make the small cross on forehead, lips and heart.");
$T[] = about_P('Responses: Profession of Faith', $R, 'The Creed said on Sundays and solemnities.', "> See the Nicene Creed in the Profession of Faith topic of Part of Mass, or the Apostles' Creed above.", "It is the whole Church's profession of faith.", "After the homily on Sundays and solemnities.", "- Bow at the Incarnation.");
$T[] = about_P('Responses: Prayer of the Faithful', $R, 'Our response to the petitions.', "> Reader: (intention)\n> All: Lord, hear our prayer.", "It is the people's prayer for the Church and the world.", "After the Creed.", "- Use the response given by the reader.");
$T[] = about_P('Responses: Liturgy of the Eucharist', $R, 'The responses from the preparation of the gifts to the Preface.', "> All: Blessed be God for ever.\n> All: May the Lord accept the sacrifice at your hands for the praise and glory of his name, for our good and the good of all his holy Church.\n> All: Amen.\n> Priest: The Lord be with you. All: And with your spirit.\n> Priest: Lift up your hearts. All: We lift them up to the Lord.\n> Priest: Let us give thanks to the Lord our God. All: It is right and just.", "They accompany the offering of the gifts and the Preface dialogue.", "From the presentation of the bread and wine to the Sanctus.", "- Know these exact words by heart.");
$T[] = about_P('Responses: Eucharistic Prayer', $R, 'Sanctus, Memorial Acclamation and Great Amen.', "> Holy, Holy, Holy Lord God of hosts. Heaven and earth are full of your glory. Hosanna in the highest. Blessed is he who comes in the name of the Lord. Hosanna in the highest.\n> We proclaim your Death, O Lord, and profess your Resurrection until you come again. (or: When we eat this Bread and drink this Cup...; or: Save us, Savior of the world...)\n> Amen.", "They are the assembly's acclamations in the Eucharistic Prayer.", "After the Preface, after the Consecration and at the doxology.", "- The Great Amen is the most important Amen.");
$T[] = about_P('Responses: Communion Rite', $R, 'From the Our Father to the Prayer after Communion.', "> All: For the kingdom, the power and the glory are yours now and for ever.\n> All: And with your spirit.\n> All: Lamb of God, you take away the sins of the world, have mercy on us.\n> All: Lord, I am not worthy that you should enter under my roof, but only say the word and my soul shall be healed.\n> Communion: Amen.\n> All: Amen.", "They prepare and complete our reception of Communion.", "From the Our Father to the Prayer after Communion.", "- The words before Communion are said by all in a clear voice.");
$T[] = about_P('Responses: Concluding Rites', $R, 'The blessing and dismissal.', "> Priest: The Lord be with you.\n> All: And with your spirit.\n> Priest: May almighty God bless you, the Father, and the Son, and the Holy Spirit.\n> All: Amen.\n> Priest: Go forth, the Mass is ended.\n> All: Thanks be to God.", "They send us out to live the Gospel.", "At the end of Mass.", "- Respond clearly and stay until the end.");

$S = 'Prayers and Information for Servants';
$T[] = about_P('Prayers Before and After Serving', $S, 'A place for the prayers the PYM uses before and after serving.', "?? The official MQAP-PYM prayers before and after serving are to be entered here by the administrators. Do not substitute unapproved texts.", "A short prayer calms the heart and reminds the server whom he or she is serving.", "Before vesting and after Mass in the sacristy.", "- Pray together as a team when possible.");
$T[] = about_P('Liturgical Terminology', $S, 'Words a server should know.', "- **Sanctuary** – the area around the altar.\n- **Nave** – the main body of the church where the people sit.\n- **Ambo** – the lectern from which the readings are proclaimed.\n- **Credence table** – the side table for vessels.\n- **Presidential chair** – the priest's chair.\n- **Introit/Entrance chant** – the song at the start of Mass.\n- **Collect** – the opening prayer.\n- **Lavabo** – the washing of the priest's hands.\n- **Epiclesis** – the prayer calling the Holy Spirit.\n- **Anamnesis** – remembrance of Christ's death and resurrection.", "Using correct terms makes instructions clear and respectful.", "When learning or teaching serving duties.", "- Learn a few new words each week.");
$T[] = about_P('Liturgical Objects and Their Purpose', $S, 'The names and uses of important items.', "- **Altar** – table of the Eucharistic sacrifice.\n- **Tabernacle** – place where the Blessed Sacrament is reserved.\n- **Sanctuary lamp** – a lamp burning near the tabernacle.\n- **Chalice** – cup for the Precious Blood.\n- **Paten** – plate for the host.\n- **Ciborium** – vessel for hosts for Communion.\n- **Corporal** – white cloth on the altar under the chalice and paten.\n- **Purificator** – cloth for wiping the chalice.\n- **Pall** – stiff cover for the chalice.\n- **Cruets** – small vessels for water and wine.\n- **Missal** – book for the prayers of the priest.\n- **Lectionary** – book of readings.\n- **Book of the Gospels** – book of the Gospel readings.\n- **Thurible and boat** – incense vessels.\n- **Processional cross** – cross carried in procession.\n- **Bell** – used at the Eucharistic Prayer.\n- **Vestments** – alb, stole, chasuble in the color of the season.", "Each object has a particular use and must be handled with care.", "When setting up the altar and credence table.", "- Never touch the chalice, paten or ciborium unless assigned.");
$T[] = about_P('Liturgical Colors', $S, 'Vestment colors and their meaning.', "- **Green** – Ordinary Time.\n- **Violet** – Advent and Lent.\n- **White** – Christmas, Easter, feasts of the Lord, Mary and saints who are not martyrs.\n- **Red** – Palm Sunday, Good Friday, Pentecost, feasts of martyrs and apostles.\n- **Rose** – may be used on Gaudete Sunday and Laetare Sunday.", "The colors express the mood of the season or feast.", "On every Mass day.", "- Check the liturgical calendar so you know the color of the day.");

return $T;
