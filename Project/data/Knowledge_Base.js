window.LESSONS = {
  frontend: [
    {
      title: "HTML si DOM",
      topics: [
        {
          name: "HTML Fundamentals",
          content: "HTML defineste structura unei pagini web. Elementele HTML formeaza arborele DOM, iar browserul foloseste acest arbore pentru a afisa continutul."
        },
        {
          name: "DOM Model",
          content: "DOM este modelul obiectual al documentului. Prin JavaScript poti selecta elemente, modifica text, schimba clase si reactiona la actiunile utilizatorului."
        },
        {
          name: "Event System",
          content: "Evenimentele permit interactiune: click, keydown, submit, mouseover. Un handler de eveniment executa o functie cand utilizatorul face o actiune."
        }
      ]
    },
    {
      title: "CSS Layout",
      topics: [
        {
          name: "Box Model",
          content: "Box model include content, padding, border si margin. El decide cat spatiu ocupa un element si cum interactioneaza cu elementele din jur."
        },
        {
          name: "Flexbox",
          content: "Flexbox ajuta la alinierea elementelor pe o axa. Este util pentru meniuri, butoane, carduri si layout-uri responsive simple."
        },
        {
          name: "Grid",
          content: "CSS Grid organizeaza elementele pe randuri si coloane. Este bun pentru dashboard-uri, galerii si structuri bidimensionale."
        }
      ]
    },
    {
      title: "JavaScript Core",
      topics: [
        {
          name: "Async Programming",
          content: "JavaScript foloseste Promise si async/await pentru operatii care dureaza, cum ar fi fetch catre API. Astfel interfata nu se blocheaza."
        },
        {
          name: "Rendering Pipeline",
          content: "Browserul construieste DOM, CSSOM, calculeaza layout-ul si apoi picteaza pagina. Modificarile dese pot afecta performanta."
        }
      ]
    }
  ],
  backend: [
    {
      title: "HTTP si API",
      topics: [
        {
          name: "HTTP Protocol",
          content: "HTTP este protocolul prin care browserul comunica cu serverul. Metodele cele mai folosite sunt GET pentru citire si POST pentru trimitere de date."
        },
        {
          name: "REST Architecture",
          content: "REST organizeaza API-ul pe resurse si endpoint-uri. Serverul raspunde cu date, de obicei JSON, iar clientul decide cum le afiseaza."
        }
      ]
    },
    {
      title: "Security",
      topics: [
        {
          name: "Authentication",
          content: "Autentificarea verifica identitatea utilizatorului. In proiect se folosesc sesiuni PHP si parola salvata cu password_hash."
        },
        {
          name: "SQL Injection",
          content: "SQL Injection apare cand datele utilizatorului sunt puse direct in query. Prepared statements protejeaza baza de date."
        }
      ]
    }
  ],
  java: [
    {
      title: "OOP",
      topics: [
        { name: "Classes & Objects", content: "O clasa descrie structura si comportamentul, iar obiectul este o instanta concreta a clasei." },
        { name: "Inheritance", content: "Mostenirea permite reutilizarea codului si definirea unei relatii intre clase." }
      ]
    },
    {
      title: "JVM",
      topics: [
        { name: "Bytecode", content: "Codul Java este compilat in bytecode, iar JVM il executa pe sisteme diferite." },
        { name: "Garbage Collector", content: "Garbage Collector elibereaza automat memoria care nu mai este folosita." }
      ]
    }
  ],
  c: [
    {
      title: "Memory",
      topics: [
        { name: "Pointers", content: "Un pointer stocheaza adresa unei variabile. Pointerii sunt importanti pentru memorie dinamica si structuri de date." },
        { name: "Stack vs Heap", content: "Stack-ul este folosit pentru date locale, iar heap-ul pentru memorie alocata dinamic." }
      ]
    },
    {
      title: "System Concepts",
      topics: [
        { name: "Struct", content: "Struct permite gruparea mai multor campuri sub un singur tip de date." },
        { name: "Bitwise Operations", content: "Operatiile pe biti lucreaza direct cu reprezentarea binara: &, |, ^ si shift-uri." }
      ]
    }
  ],
  cpp: [
    {
      title: "OOP in C++",
      topics: [
        { name: "Constructors", content: "Constructorii initializeaza obiectele automat la creare." },
        { name: "Polymorphism", content: "Polimorfismul permite ca acelasi apel sa execute comportamente diferite in clase diferite." }
      ]
    },
    {
      title: "Modern C++",
      topics: [
        { name: "Smart Pointers", content: "Smart pointers ajuta la gestionarea automata a memoriei si reduc riscul de memory leaks." },
        { name: "Move Semantics", content: "Move semantics muta resurse in loc sa le copieze, reducand costul pentru obiecte mari." }
      ]
    }
  ],
  sql: [
    {
      title: "Query Basics",
      topics: [
        { name: "SELECT", content: "SELECT extrage date din tabele. Poti filtra cu WHERE si sorta cu ORDER BY." },
        { name: "JOIN", content: "JOIN combina date din mai multe tabele pe baza unei relatii intre coloane." }
      ]
    },
    {
      title: "Database Design",
      topics: [
        { name: "Normalization", content: "Normalizarea reduce duplicarea datelor si ajuta la pastrarea consistentei." },
        { name: "Transactions", content: "Tranzactiile grupeaza operatii astfel incat toate reusesc sau toate sunt anulate." }
      ]
    }
  ]
};