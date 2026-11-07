<?php
// $Id: modinfo.php 1058 2013-08-25 09:15:13Z st.flohrer@gmail.com $
// Module Info

// The name of this module
define("_MI_CCENTER_NAME","Contact Center");

// A brief description of this module
define("_MI_CCENTER_DESC","Contactformulier met opslag en beheer van berichten");

// Sub Menu
define("_MI_CCENTER_MYCONTACT", "Mijn berichten");
define("_MI_CCENTER_MYCHARGE", "Voor mij");
define("_MI_CCENTER_STAFFDESK", "Medewerkersbalie");

// Admin Menu
define("_MI_CCENTER_FORMADMIN", "Formulieren");
define("_MI_CCENTER_MSGADMIN", "Berichten");
define("_MI_CCENTER_HELP", "Over ccenter");

// A brief template of this module
define("_MI_CCENTER_INDEX_TPL", "Lijst met formulieren");
define("_MI_CCENTER_FORM_TPL", "Contactformulier");
define("_MI_CCENTER_CUST_TPL", "Contactformulier (eigen sjabloon)");
define("_MI_CCENTER_CONF_TPL", "Invoer van het formulier bevestigen");
define("_MI_CCENTER_LIST_TPL", "Lijst met mijn berichten");
define("_MI_CCENTER_CHARGE_TPL", "Lijst met berichten voor mij");
define("_MI_CCENTER_MSGS_TPL", "Contactbericht tonen");
define("_MI_CCENTER_RECEPT_TPL", "Medewerkersbalie tonen");
define("_MI_CCENTER_WIDGET_TPL", "Formulierelementen");

// A brief blocks of this module
define("_MI_CCENTER_BLOCK_RECEIPT","Voor mij");
define("_MI_CCENTER_BLOCK_FORM","Contactformulier");

// Configs
define("_MI_CCENTER_LISTS","Aantal regels in lijsten");
define("_MI_CCENTER_LISTS_DESC","Aantal regels dat in een lijst wordt getoond");
define("_MI_CCENTER_DEF_ATTRS","Standaardopties");
define("_MI_CCENTER_DEF_ATTRS_DESC","Standaardwaarden voor formulierdefinities, als JSON-object (<a href='help.php#attr'>standaardopties</a>). Voorbeeld: <tt>{&quot;size&quot;:60,&quot;rows&quot;:5,&quot;cols&quot;:50}</tt> (de vroegere vorm <tt>size=60,rows=5</tt> wordt nog gelezen)");
define("_MI_CCENTER_STATUS_COMBO", "Statuskeuzes");
define("_MI_CCENTER_STATUS_COMBO_DESC","Opmaak: <tt>Label: [status1[ status2...]]</tt>, meerdere regels mogelijk. De status is een teken uit (-,a,b,c). Voorbeeld: <tt>Open: - a</tt>");
define("_MI_CCENTER_STATUS_COMBO_DEF","Alles: - a b c\nOpen: - a\nGesloten: b c\n--------:\nWachtend: -\nIn behandeling: a\nBeantwoord: b\nAfgehandeld: c\n");

// Notifications
define("_MI_CCENTER_GLOBAL_NOTIFY","Alle formulieren");
define("_MI_CCENTER_FORM_NOTIFY","Dit formulier");
define("_MI_CCENTER_MESSAGE_NOTIFY","Dit bericht");

define("_MI_CCENTER_NEWPOST_NOTIFY","Contactbericht");
define("_MI_CCENTER_NEWPOST_NOTIFY_CAP","Melding bij een nieuw contactbericht");
define("_MI_CCENTER_NEWPOST_SUBJECT","Nieuw contactbericht");

define("_MI_CCENTER_STATUS_NOTIFY","Status gewijzigd");
define("_MI_CCENTER_STATUS_NOTIFY_CAP","Melding bij een statuswijziging");
define("_MI_CCENTER_STATUS_SUBJECT","Status:[{X_MODULE}]{FORM_NAME}");

define("_MI_SAMPLE_FORM","Voorbeeldformulier aanmaken");
define("_MI_SAMPLE_TITLE","Neem contact op");
define("_MI_SAMPLE_DESC","Vul het volgende formulier in om contact met ons op te nemen.");
define("_MI_SAMPLE_DEFS","Uw naam*,size=40\nE-mail*,mail,size=60\nOnderwerp*,radio,Inhoud van de site,Vraag over ons,Anders\nBericht,textarea,cols=50,rows=5");

// for altsys 
if (!defined('_MD_A_MYMENU_MYTPLSADMIN')) {
    define('_MD_A_MYMENU_MYTPLSADMIN','Sjablonen');
    define('_MD_A_MYMENU_MYBLOCKSADMIN','Blokken/toegang');
    define('_MD_A_MYMENU_MYPREFERENCES','Voorkeuren');
}
define('_MI_CCENTER_ADMTABLE_TPL', 'Tabel van het beheer');
?>
