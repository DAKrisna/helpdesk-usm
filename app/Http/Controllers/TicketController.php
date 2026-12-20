<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TicketController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query("q", ""));
        $categoryId = $request->query("category_id");
        $status = trim((string) $request->query("status", ""));
        $priority = trim((string) $request->query("priority", ""));
        $priorities = ["low", "medium", "high"];
        if (!in_array($priority, $priorities, true)) {
            $priority = "";
        }

        // "Tiket Saya" hanya berlaku untuk pengguna terautentikasi.
        $mine = $request->user() && $request->boolean("mine");

        $categories = Category::orderBy("name")->get();
        $statuses = ["open", "in_progress", "closed"];
        $perPageOptions = [10, 25, 50];
        $perPage = (int) $request->query("per_page", 10);
        if (!in_array($perPage, $perPageOptions, true)) {
            $perPage = 10;
        }

        $filtered = $this->filteredQuery($request);

        $tickets = (clone $filtered)
            ->with(["category", "user"])
            ->latest()
            ->paginate($perPage)
            ->withQueryString();

        // Ringkasan mengikuti filter aktif: satu query agregat, bukan empat.
        $statusCounts = (clone $filtered)
            ->selectRaw("status, count(*) as aggregate")
            ->groupBy("status")
            ->pluck("aggregate", "status");

        $stats = [
            "total" => $statusCounts->sum(),
            "open" => $statusCounts["open"] ?? 0,
            "in_progress" => $statusCounts["in_progress"] ?? 0,
            "closed" => $statusCounts["closed"] ?? 0,
        ];

        return view("tickets.index", compact("tickets", "stats", "categories", "statuses", "priorities", "q", "categoryId", "status", "priority", "mine", "perPage", "perPageOptions"));
    }

    /**
     * Query dasar yang menerapkan semua filter Daftar Tiket.
     * Dipakai bersama oleh index() dan export() agar hasilnya identik.
     */
    private function filteredQuery(Request $request)
    {
        $q = trim((string) $request->query("q", ""));
        $categoryId = $request->query("category_id");
        $status = trim((string) $request->query("status", ""));
        $priority = trim((string) $request->query("priority", ""));

        if (!in_array($priority, ["low", "medium", "high"], true)) {
            $priority = "";
        }

        return Ticket::query()
            ->when($q !== "", fn ($query) => $query->where("title", "like", "%" . $q . "%"))
            ->when(!empty($categoryId), fn ($query) => $query->where("category_id", $categoryId))
            ->when($status !== "", fn ($query) => $query->where("status", $status))
            ->when($priority !== "", fn ($query) => $query->where("priority", $priority))
            ->when($request->user() && $request->boolean("mine"), fn ($query) => $query->where("user_id", $request->user()->id));
    }

    public function export(Request $request)
    {
        $tickets = $this->filteredQuery($request)->with(["category", "user"])->latest()->cursor();

        return response()->streamDownload(function () use ($tickets) {
            $out = fopen("php://output", "w");

            // BOM agar Excel membaca UTF-8 dengan benar.
            fwrite($out, "\xEF\xBB\xBF");

            fputcsv($out, ["ID", "Judul", "Kategori", "Prioritas", "Status", "Pelapor", "Tanggal Dibuat"]);

            foreach ($tickets as $ticket) {
                fputcsv($out, [
                    $ticket->id,
                    $ticket->title,
                    $ticket->category?->name,
                    $ticket->priority,
                    $ticket->status,
                    $ticket->user?->name,
                    $ticket->created_at?->format("Y-m-d H:i"),
                ]);
            }

            fclose($out);
        }, "tiket-" . now()->format("Ymd-His") . ".csv", ["Content-Type" => "text/csv; charset=UTF-8"]);
    }

    public function create()
    {
        $categories = Category::orderBy("name")->get();
        $priorities = ["low", "medium", "high"];

        return view("tickets.create", compact("categories", "priorities"));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            "title" => ["required", "string", "max:120"],
            "category_id" => ["required", "integer", "exists:categories,id"],
            "priority" => ["required", "string", "in:low,medium,high"],
            "description" => ["required", "string"],
            "attachment" => ["nullable", "image", "mimes:jpg,jpeg,png,webp", "max:2048"],
        ]);

        $ticket = Ticket::create([
            "user_id" => Auth::id(),
            "category_id" => $validated["category_id"],
            "title" => $validated["title"],
            "description" => $validated["description"],
            "priority" => $validated["priority"],
            "status" => "open",
            "attachment_path" => $request->file("attachment")?->store("tickets/attachments", "public"),
        ]);

        $ticket->statusLogs()->create([
            "user_id" => Auth::id(),
            "from_status" => null,
            "to_status" => $ticket->status,
        ]);

        return redirect()
            ->route("tickets.show", $ticket)
            ->with("success", "Tiket baru berhasil dibuat.");
    }

    public function show(Ticket $ticket)
    {
        $ticket->load(["category", "user"]);
        $comments = $ticket->comments()->with("user")->oldest()->get();
        $statusLogs = $ticket->statusLogs()->with("user")->latest()->get();

        return view("tickets.show", compact("ticket", "comments", "statusLogs"));
    }

    public function storeComment(Request $request, Ticket $ticket)
    {
        $validated = $request->validate([
            "body" => ["required", "string", "max:2000"],
        ]);

        $ticket->comments()->create([
            "user_id" => $request->user()->id,
            "body" => $validated["body"],
        ]);

        return redirect()
            ->route("tickets.show", $ticket)
            ->with("success", "Komentar berhasil ditambahkan.");
    }

    public function edit(Request $request, Ticket $ticket)
    {
        abort_unless((int) $request->user()->id === (int) $ticket->user_id, 403, "Anda tidak berhak mengedit tiket ini.");

        $categories = Category::orderBy("name")->get();
        $priorities = ["low", "medium", "high"];
        $statuses = ["open", "in_progress", "closed"];

        return view("tickets.edit", compact("ticket", "categories", "priorities", "statuses"));
    }

    public function update(Request $request, Ticket $ticket)
    {
        abort_unless((int) $request->user()->id === (int) $ticket->user_id, 403, "Anda tidak berhak memperbarui tiket ini.");

        $validated = $request->validate([
            "title" => ["required", "string", "max:120"],
            "category_id" => ["required", "integer", "exists:categories,id"],
            "priority" => ["required", "string", "in:low,medium,high"],
            "status" => ["required", "string", "in:open,in_progress,closed"],
            "description" => ["required", "string"],
        ]);

        $originalStatus = $ticket->status;

        $ticket->update($validated);

        if ($originalStatus !== $ticket->status) {
            $ticket->statusLogs()->create([
                "user_id" => $request->user()->id,
                "from_status" => $originalStatus,
                "to_status" => $ticket->status,
            ]);
        }

        return redirect()
            ->route("tickets.show", $ticket)
            ->with("success", "Tiket berhasil diperbarui.");
    }

    public function destroy(Request $request, Ticket $ticket)
    {
        abort_unless((int) $request->user()->id === (int) $ticket->user_id, 403, "Anda tidak berhak menghapus tiket ini.");

        $ticket->delete();

        return redirect()
            ->route("tickets.index")
            ->with("success", "Tiket berhasil dihapus.");
    }

    public function profil()
    {
        $pelapor = [
            "nama" => "Nadia Pratama",
            "prodi" => "Teknik Informatika",
            "masalah" => [
                "Koneksi Wi-Fi laboratorium terputus",
                "Proyektor ruang kelas tidak menampilkan gambar",
                "Akun portal akademik gagal login",
            ],
        ];

        return view("tickets.profil", compact("pelapor"));
    }
}
