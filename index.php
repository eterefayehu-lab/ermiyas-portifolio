<?php
$status = "";
$conn = @new mysqli("localhost", "root", "", "ermiyas_portfolio");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if ($conn->connect_error) {
        $status = "db_error";
    } else {
        $name = trim($_POST["name"] ?? "");
        $email = trim($_POST["email"] ?? "");
        $project_type = trim($_POST["project_type"] ?? "");
        $message = trim($_POST["message"] ?? "");

        if (!empty($name) && !empty($email) && !empty($message)) {
            $stmt = $conn->prepare("INSERT INTO contact_messages (sender_name, sender_email, project_type, message) VALUES (?, ?, ?, ?)");
            if ($stmt) {
                $stmt->bind_param("ssss", $name, $email, $project_type, $message);
                $status = $stmt->execute() ? "success" : "db_error";
                $stmt->close();
            } else {
                $status = "db_error";
            }
        } else {
            $status = "empty";
        }
    }
}
if ($conn && !$conn->connect_error) {
    $conn->close();
}
?>
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ermiyas Terefayehu — Systems Developer &amp; UI Engineer</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=Outfit:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Outfit', sans-serif; }
        .font-serif-editorial { font-family: 'Instrument Serif', serif; }
    </style>
</head>
<body class="bg-[#FFF8F3] text-[#2C2421] antialiased selection:bg-amber-600 selection:text-white">

    <header class="sticky top-0 z-50 bg-[#FFF8F3]/90 backdrop-blur border-b border-orange-900/10">
        <div class="max-w-6xl mx-auto px-6 py-4 flex justify-between items-center">
            <a href="#" class="font-serif-editorial text-3xl font-bold tracking-tight text-amber-950">
                ET<span class="text-orange-600">.</span>
            </a>
            <nav class="hidden sm:flex items-center space-x-8 text-sm font-medium text-stone-600">
                <a href="#work" class="hover:text-amber-900 transition">Systems Work</a>
                <a href="#process" class="hover:text-amber-900 transition">Expertise</a>
                <a href="#about" class="hover:text-amber-900 transition">Background</a>
                <a href="#contact" class="px-5 py-2.5 bg-amber-900 hover:bg-amber-800 text-[#FFF8F3] rounded-full transition shadow-sm">
                    Let's Talk
                </a>
            </nav>
        </div>
    </header>

    <section class="max-w-6xl mx-auto px-6 py-20 lg:py-28">
        <div class="grid lg:grid-cols-12 gap-12 items-center">
            <div class="lg:col-span-7">
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-orange-100 text-orange-900 text-xs font-semibold tracking-wide uppercase">
                    <span class="w-2 h-2 rounded-full bg-orange-600"></span>
                    Full-Stack &amp; Systems Engineer
                </div>
                <h1 class="mt-6 text-4xl sm:text-6xl font-bold leading-[1.1] text-amber-950 font-serif-editorial">
                    Building structured software &amp; reliable database pipelines.
                </h1>
                <p class="mt-6 text-lg text-stone-600 max-w-xl leading-relaxed">
                    I'm <strong class="text-stone-900 font-semibold">Ermiyas Terefayehu</strong>—a developer focused on robust application logic, responsive frontend interfaces, and efficient data architecture.
                </p>
                <div class="mt-8 flex flex-wrap gap-4">
                    <a href="#work" class="px-7 py-3.5 bg-amber-900 hover:bg-amber-800 text-white font-semibold rounded-full shadow-sm transition">
                        View Deployed Projects
                    </a>
                    <a href="#contact" class="px-7 py-3.5 bg-white hover:bg-orange-50 text-stone-900 border border-orange-200 font-semibold rounded-full transition">
                        Connect Form
                    </a>
                </div>
            </div>

            <div class="lg:col-span-5">
                <div class="bg-amber-950 text-[#FFF8F3] p-8 sm:p-10 rounded-3xl shadow-xl relative overflow-hidden border border-orange-900/50">
                    <div class="text-xs uppercase tracking-widest text-orange-400 font-semibold">Core Focus</div>
                    <p class="font-serif-editorial text-3xl sm:text-4xl mt-4 leading-snug">
                        “Clean interfaces backed by resilient database logic.”
                    </p>
                    <div class="mt-8 pt-6 border-t border-amber-900 grid grid-cols-2 gap-4 text-sm">
                        <div>
                            <div class="text-2xl font-bold text-orange-400">Backend</div>
                            <div class="text-stone-300 mt-0.5">PHP &amp; MySQL Workflows</div>
                        </div>
                        <div>
                            <div class="text-2xl font-bold text-orange-400">Frontend</div>
                            <div class="text-stone-300 mt-0.5">Tailwind &amp; UI Design</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="work" class="max-w-6xl mx-auto px-6 py-20 border-t border-orange-900/10">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-12">
            <div>
                <span class="text-xs font-bold uppercase tracking-widest text-orange-700">Portfolio</span>
                <h2 class="text-3xl sm:text-4xl font-bold text-amber-950 font-serif-editorial mt-2">Featured Systems</h2>
            </div>
            <p class="text-stone-500 text-sm mt-2 sm:mt-0">Engineered for stability and speed.</p>
        </div>

        <div class="grid md:grid-cols-3 gap-8">
            <article class="bg-white border border-orange-900/10 rounded-2xl p-7 hover:shadow-md transition flex flex-col justify-between">
                <div>
                    <div class="w-10 h-10 rounded-xl bg-orange-100 text-orange-900 flex items-center justify-center font-bold text-sm font-serif-editorial text-lg">01</div>
                    <h3 class="text-xl font-bold text-stone-900 mt-5">Inventory Management System</h3>
                    <p class="text-stone-600 text-sm mt-2.5 leading-relaxed">
                        A relational database application tracking stock flow, product categories, and administrative user logs.
                    </p>
                </div>
                <div class="mt-6 pt-4 border-t border-stone-100 flex flex-wrap gap-2 text-xs font-medium text-stone-600">
                    <span class="px-2.5 py-1 bg-orange-50 text-orange-900 rounded-md">PHP 8</span>
                    <span class="px-2.5 py-1 bg-orange-50 text-orange-900 rounded-md">MySQL</span>
                </div>
            </article>

            <article class="bg-white border border-orange-900/10 rounded-2xl p-7 hover:shadow-md transition flex flex-col justify-between">
                <div>
                    <div class="w-10 h-10 rounded-xl bg-amber-100 text-amber-900 flex items-center justify-center font-bold text-sm font-serif-editorial text-lg">02</div>
                    <h3 class="text-xl font-bold text-stone-900 mt-5">Task Matrix &amp; Dashboard</h3>
                    <p class="text-stone-600 text-sm mt-2.5 leading-relaxed">
                        A responsive task-tracking portal designed with modular components and clean data organization.
                    </p>
                </div>
                <div class="mt-6 pt-4 border-t border-stone-100 flex flex-wrap gap-2 text-xs font-medium text-stone-600">
                    <span class="px-2.5 py-1 bg-orange-50 text-orange-900 rounded-md">JavaScript</span>
                    <span class="px-2.5 py-1 bg-orange-50 text-orange-900 rounded-md">Tailwind CSS</span>
                </div>
            </article>

            <article class="bg-white border border-orange-900/10 rounded-2xl p-7 hover:shadow-md transition flex flex-col justify-between">
                <div>
                    <div class="w-10 h-10 rounded-xl bg-stone-200 text-stone-900 flex items-center justify-center font-bold text-sm font-serif-editorial text-lg">03</div>
                    <h3 class="text-xl font-bold text-stone-900 mt-5">Secure Ingestion Gateway</h3>
                    <p class="text-stone-600 text-sm mt-2.5 leading-relaxed">
                        A backend validation pipeline ensuring safe data transfer using prepared statements and error catching.
                    </p>
                </div>
                <div class="mt-6 pt-4 border-t border-stone-100 flex flex-wrap gap-2 text-xs font-medium text-stone-600">
                    <span class="px-2.5 py-1 bg-orange-50 text-orange-900 rounded-md">Prepared Stmts</span>
                    <span class="px-2.5 py-1 bg-orange-50 text-orange-900 rounded-md">SQL</span>
                </div>
            </article>
        </div>
    </section>

    <section id="process" class="bg-orange-950/[0.03] border-y border-orange-900/10">
        <div id="about" class="max-w-6xl mx-auto px-6 py-20 grid md:grid-cols-12 gap-12">
            <div class="md:col-span-5">
                <span class="text-xs font-bold uppercase tracking-widest text-orange-700">About Ermiyas</span>
                <h2 class="text-3xl font-bold text-amber-950 font-serif-editorial mt-2">Structured engineering &amp; design.</h2>
                <p class="text-stone-600 mt-4 leading-relaxed">
                    I approach web development with a systems mindset—ensuring that UI layouts, client requests, and backend database tables sync together flawlessly.
                </p>
            </div>
            <div class="md:col-span-7 grid sm:grid-cols-2 gap-6">
                <div class="bg-white p-6 rounded-2xl border border-orange-900/10">
                    <h3 class="font-bold text-amber-950">Frontend Layouts</h3>
                    <p class="text-sm text-stone-600 mt-2">Responsive HTML5, modern Tailwind CSS styling, and clean semantic structures.</p>
                </div>
                <div class="bg-white p-6 rounded-2xl border border-orange-900/10">
                    <h3 class="font-bold text-amber-950">PHP Processing</h3>
                    <p class="text-sm text-stone-600 mt-2">Form validation, server request handling, and secure data binding.</p>
                </div>
                <div class="bg-white p-6 rounded-2xl border border-orange-900/10">
                    <h3 class="font-bold text-amber-950">MySQL Databases</h3>
                    <p class="text-sm text-stone-600 mt-2">XAMPP local server setup, table creation, and phpMyAdmin management.</p>
                </div>
                <div class="bg-white p-6 rounded-2xl border border-orange-900/10">
                    <h3 class="font-bold text-amber-950">Version Control</h3>
                    <p class="text-sm text-stone-600 mt-2">Git initialization, tracking commits, and pushing repositories to GitHub.</p>
                </div>
            </div>
        </div>
    </section>

    <section id="contact" class="max-w-6xl mx-auto px-6 py-24">
        <div class="grid lg:grid-cols-12 gap-12 items-start">
            <div class="lg:col-span-5">
                <span class="text-xs font-bold uppercase tracking-widest text-orange-700">Contact</span>
                <h2 class="text-3xl sm:text-4xl font-bold text-amber-950 font-serif-editorial mt-2">Let's build something great.</h2>
                <p class="text-stone-600 mt-4 leading-relaxed">
                    Have a project inquiry or database assignment? Submit your details below and your message will be recorded directly into Ermiyas's MySQL database.
                </p>
                <div class="mt-8 p-5 bg-white border border-orange-900/10 rounded-2xl text-sm text-stone-600 space-y-2">
                    <div><strong class="text-stone-900">Developer:</strong> Ermiyas Terefayehu</div>
                    <div><strong class="text-stone-900">Database:</strong> ermiyas_portfolio</div>
                </div>
            </div>

            <div class="lg:col-span-7 bg-white p-8 sm:p-10 rounded-3xl border border-orange-900/10 shadow-sm">
                <?php if ($status === 'success'): ?>
                    <div class="mb-6 p-4 bg-orange-50 border border-orange-200 text-orange-950 rounded-xl text-sm font-medium">
                        Success! Your message has been stored in Ermiyas's database.
                    </div>
                <?php elseif ($status === 'empty'): ?>
                    <div class="mb-6 p-4 bg-amber-50 border border-amber-200 text-amber-950 rounded-xl text-sm font-medium">
                        Please fill out all required fields before submitting.
                    </div>
                <?php elseif ($status === 'db_error'): ?>
                    <div class="mb-6 p-4 bg-red-50 border border-red-200 text-red-950 rounded-xl text-sm font-medium">
                        Database error. Ensure MySQL is running in XAMPP and the ermiyas_portfolio database exists.
                    </div>
                <?php endif; ?>

                <form action="#contact" method="POST" class="space-y-5">
                    <div class="grid sm:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-stone-700 mb-2">Sender Name *</label>
                            <input type="text" name="name" required placeholder="Abebe Kebede"
                                class="w-full px-4 py-3 bg-[#FFF8F3] border border-orange-900/20 rounded-xl text-stone-900 focus:outline-none focus:border-amber-900">
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-stone-700 mb-2">Email Address *</label>
                            <input type="email" name="email" required placeholder="abebe@example.com"
                                class="w-full px-4 py-3 bg-[#FFF8F3] border border-orange-900/20 rounded-xl text-stone-900 focus:outline-none focus:border-amber-900">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-stone-700 mb-2">System / Project Scope</label>
                        <select name="project_type"
                            class="w-full px-4 py-3 bg-[#FFF8F3] border border-orange-900/20 rounded-xl text-stone-900 focus:outline-none focus:border-amber-900">
                            <option value="Full-Stack Web Application">Full-Stack Web Application</option>
                            <option value="Database Architecture">Database Architecture</option>
                            <option value="Frontend UI Design">Frontend UI Design</option>
                            <option value="Custom Software Solution">Custom Software Solution</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-stone-700 mb-2">Message Payload *</label>
                        <textarea name="message" rows="4" required placeholder="Describe your system requirements or project goals..."
                            class="w-full px-4 py-3 bg-[#FFF8F3] border border-orange-900/20 rounded-xl text-stone-900 focus:outline-none focus:border-amber-900"></textarea>
                    </div>

                    <button type="submit"
                        class="w-full py-3.5 bg-amber-900 hover:bg-amber-800 text-white font-semibold rounded-xl transition shadow-sm">
                        Transmit Inquiry
                    </button>
                </form>
            </div>
        </div>
    </section>

    <footer class="border-t border-orange-900/10 py-8 text-center text-sm text-stone-500">
        &copy; <?php echo date("Y"); ?> Ermiyas Terefayehu. Built with PHP, Tailwind CSS &amp; MySQL.
    </footer>

</body>
</html>