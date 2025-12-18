<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Outlet;
use App\Models\Paket;
use App\Models\Member;
use App\Models\Pelanggan;
use App\Models\Transaksi;
use App\Models\DetailTransaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ApiController extends Controller
{
    /**
     * ============================================
     * AUTHENTICATION
     * ============================================
     */
    
    /**
     * Login - All roles
     * POST /api/login
     */
    public function login(Request $request)
{
    $validator = Validator::make($request->all(), [
        'login' => 'required|string', // bisa email atau username
        'password' => 'required',
        'outlet_id' => 'required|exists:outlets,id'
    ]);

    if ($validator->fails()) {
        return response()->json([
            'success' => false,
            'message' => 'Validasi gagal',
            'errors' => $validator->errors()
        ], 422);
    }

    // Cari user berdasarkan email atau username
    $user = User::where('email', $request->login)
        ->orWhere('name', $request->login)
        ->first();

    if (!$user || !Hash::check($request->password, $user->password)) {
        return response()->json([
            'success' => false,
            'message' => 'Email/username atau password salah'
        ], 401);
    }

    // VALIDASI: Kasir harus punya outlet_id dan harus sesuai dengan outlet_id yang di-login
    if ($user->hasRole('kasir')) {
        if (!$user->outlet_id) {
            return response()->json([
                'success' => false,
                'message' => 'Kasir tidak memiliki outlet yang ter-assign'
            ], 403);
        }
        
        if ($user->outlet_id != $request->outlet_id) {
            return response()->json([
                'success' => false,
                'message' => 'Outlet yang dipilih tidak sesuai dengan data Anda'
            ], 403);
        }
    }

    // Create token
    $token = $user->createToken('desktop-app')->plainTextToken;

    return response()->json([
        'success' => true,
        'message' => 'Login berhasil',
        'data' => [
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'outlet_id' => $user->outlet_id,
                'outlet' => $user->outlet,
                'roles' => $user->getRoleNames()
            ],
            'token' => $token
        ]
    ]);
}

    /**
     * Logout - All roles
     * POST /api/logout
     */
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'success' => true,
            'message' => 'Logout berhasil'
        ]);
    }

    /**
     * Get current user info
     * GET /api/me
     */
    public function me(Request $request)
    {
        $user = $request->user()->load('outlet');
        
        return response()->json([
            'success' => true,
            'data' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'outlet_id' => $user->outlet_id,
                'outlet' => $user->outlet,
                'roles' => $user->getRoleNames()
            ]
        ]);
    }

    /**
     * ============================================
     * OUTLET MANAGEMENT (Admin only)
     * ============================================
     */
    
    /**
     * Get all outlets
     * GET /api/outlets
     */
    public function getOutlets()
    {
        $outlets = Outlet::all();

        return response()->json([
            'success' => true,
            'data' => $outlets
        ]);
    }

    /**
     * Create outlet - Admin only
     * POST /api/outlets
     */
    public function createOutlet(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama' => 'required|string|max:255',
            'alamat' => 'required|string',
            'no_telp' => 'required|string|max:20'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        $outlet = Outlet::create($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Outlet berhasil ditambahkan',
            'data' => $outlet
        ], 201);
    }

    /**
     * Update outlet - Admin only
     * PUT /api/outlets/{id}
     */
    public function updateOutlet(Request $request, $id)
    {
        $outlet = Outlet::find($id);

        if (!$outlet) {
            return response()->json([
                'success' => false,
                'message' => 'Outlet tidak ditemukan'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'nama' => 'sometimes|required|string|max:255',
            'alamat' => 'sometimes|required|string',
            'no_telp' => 'sometimes|required|string|max:20'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        $outlet->update($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Outlet berhasil diupdate',
            'data' => $outlet
        ]);
    }

    /**
     * Delete outlet - Admin only
     * DELETE /api/outlets/{id}
     */
    public function deleteOutlet($id)
    {
        $outlet = Outlet::find($id);

        if (!$outlet) {
            return response()->json([
                'success' => false,
                'message' => 'Outlet tidak ditemukan'
            ], 404);
        }

        $outlet->delete();

        return response()->json([
            'success' => true,
            'message' => 'Outlet berhasil dihapus'
        ]);
    }

    /**
     * ============================================
     * PAKET MANAGEMENT (Admin only)
     * ============================================
     */
    
    /**
     * Get all pakets
     * GET /api/pakets?outlet_id={outlet_id}
     */
    public function getPakets(Request $request)
    {
        $query = Paket::with('outlet');

        if ($request->has('outlet_id')) {
            $query->where('outlet_id', $request->outlet_id);
        }

        $pakets = $query->get();

        return response()->json([
            'success' => true,
            'data' => $pakets
        ]);
    }

    /**
     * Create paket - Admin only
     * POST /api/pakets
     */
    public function createPaket(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'outlet_id' => 'required|exists:outlets,id',
            'jenis_paket' => 'required|in:kiloan,selimut,bedcover,kaos,lain',
            'nama_paket' => 'required|string|max:255',
            'harga' => 'required|numeric|min:0'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        $paket = Paket::create($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Paket berhasil ditambahkan',
            'data' => $paket->load('outlet')
        ], 201);
    }

    /**
     * Update paket - Admin only
     * PUT /api/pakets/{id}
     */
    public function updatePaket(Request $request, $id)
    {
        $paket = Paket::find($id);

        if (!$paket) {
            return response()->json([
                'success' => false,
                'message' => 'Paket tidak ditemukan'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'outlet_id' => 'sometimes|required|exists:outlets,id',
            'jenis_paket' => 'sometimes|required|in:kiloan,selimut,bedcover,kaos,lain',
            'nama_paket' => 'sometimes|required|string|max:255',
            'harga' => 'sometimes|required|numeric|min:0'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        $paket->update($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Paket berhasil diupdate',
            'data' => $paket->load('outlet')
        ]);
    }

    /**
     * Delete paket - Admin only
     * DELETE /api/pakets/{id}
     */
    public function deletePaket($id)
    {
        $paket = Paket::find($id);

        if (!$paket) {
            return response()->json([
                'success' => false,
                'message' => 'Paket tidak ditemukan'
            ], 404);
        }

        $paket->delete();

        return response()->json([
            'success' => true,
            'message' => 'Paket berhasil dihapus'
        ]);
    }

    /**
     * ============================================
     * USER MANAGEMENT (Admin only)
     * ============================================
     */
    
    /**
     * Get all users
     * GET /api/users
     */
    public function getUsers()
    {
        $users = User::with('outlet')->get()->map(function($user) {
            return [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'outlet_id' => $user->outlet_id,
                'outlet' => $user->outlet,
                'roles' => $user->getRoleNames()
            ];
        });

        return response()->json([
            'success' => true,
            'data' => $users
        ]);
    }

    /**
     * Create user - Admin only
     * POST /api/users
     */
    public function createUser(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'outlet_id' => 'nullable|exists:outlets,id',
            'role' => 'required|in:admin,kasir,owner'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'outlet_id' => $request->outlet_id
        ]);

        $user->assignRole($request->role);

        return response()->json([
            'success' => true,
            'message' => 'User berhasil ditambahkan',
            'data' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'outlet_id' => $user->outlet_id,
                'roles' => $user->getRoleNames()
            ]
        ], 201);
    }

    /**
     * Update user - Admin only
     * PUT /api/users/{id}
     */
    public function updateUser(Request $request, $id)
    {
        $user = User::find($id);

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'User tidak ditemukan'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|required|string|max:255',
            'email' => 'sometimes|required|email|unique:users,email,' . $id,
            'password' => 'sometimes|required|string|min:6',
            'outlet_id' => 'nullable|exists:outlets,id',
            'role' => 'sometimes|required|in:admin,kasir,owner'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        $data = $request->only(['name', 'email', 'outlet_id']);
        
        if ($request->has('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        if ($request->has('role')) {
            $user->syncRoles([$request->role]);
        }

        return response()->json([
            'success' => true,
            'message' => 'User berhasil diupdate',
            'data' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'outlet_id' => $user->outlet_id,
                'roles' => $user->getRoleNames()
            ]
        ]);
    }

    /**
     * Delete user - Admin only
     * DELETE /api/users/{id}
     */
    public function deleteUser($id)
    {
        $user = User::find($id);

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'User tidak ditemukan'
            ], 404);
        }

        $user->delete();

        return response()->json([
            'success' => true,
            'message' => 'User berhasil dihapus'
        ]);
    }

        /**
     * ============================================
     * MEMBER MANAGEMENT
     * ============================================
     */

    /**
     * Get all members
     * GET /api/members
     */
    public function getMembers()
    {
        $members = Member::all();
        return response()->json([
            'success' => true,
            'data' => $members
        ]);
    }

    /**
     * Get member by ID
     * GET /api/members/{id}
     */
    public function getMember($id)
    {
        $member = Member::find($id);
        if (!$member) {
            return response()->json([
                'success' => false,
                'message' => 'Member tidak ditemukan'
            ], 404);
        }
        return response()->json([
            'success' => true,
            'data' => $member
        ]);
    }

    /**
     * Create member - Admin & Kasir
     * POST /api/members
     */
    public function createMember(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama' => 'required|string|max:255',
            'alamat' => 'required|string',
            'jenis_kelamin' => 'required|in:L,P',
            'no_telp' => 'required|string|max:20'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        $member = Member::create($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Member berhasil ditambahkan',
            'data' => $member
        ], 201);
    }

    /**
     * Update member - Admin & Kasir
     * PUT /api/members/{id}
     */
    public function updateMember(Request $request, $id)
    {
        $member = Member::find($id);

        if (!$member) {
            return response()->json([
                'success' => false,
                'message' => 'Member tidak ditemukan'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'nama' => 'sometimes|required|string|max:255',
            'alamat' => 'sometimes|required|string',
            'jenis_kelamin' => 'sometimes|required|in:L,P',
            'no_telp' => 'sometimes|required|string|max:20'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        $member->update($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Member berhasil diupdate',
            'data' => $member
        ]);
    }

    /**
     * Delete member - Admin & Kasir
     * DELETE /api/members/{id}
     */
    public function deleteMember($id)
    {
        $member = Member::find($id);

        if (!$member) {
            return response()->json([
                'success' => false,
                'message' => 'Member tidak ditemukan'
            ], 404);
        }

        // Check if member has transactions
        $hasTransactions = Transaksi::where('member_id', $id)->exists();
        
        if ($hasTransactions) {
            return response()->json([
                'success' => false,
                'message' => 'Member tidak dapat dihapus karena memiliki transaksi terkait'
            ], 400);
        }

        $member->delete();

        return response()->json([
            'success' => true,
            'message' => 'Member berhasil dihapus'
        ]);
    }

    /**
     * ============================================
     * PELANGGAN MANAGEMENT (Admin & Kasir)
     * ============================================
     */
    
    /**
     * Get all pelanggan
     * GET /api/pelanggan
     */
    public function getPelanggan()
    {
        $pelanggan = Pelanggan::all();

        return response()->json([
            'success' => true,
            'data' => $pelanggan
        ]);
    }

    /**
     * Create pelanggan - Admin & Kasir
     * POST /api/pelanggan
     */
    public function createPelanggan(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama' => 'required|string|max:255',
            'alamat' => 'required|string',
            'no_telp' => 'required|string|max:20'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        $pelanggan = Pelanggan::create($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Pelanggan berhasil ditambahkan',
            'data' => $pelanggan
        ], 201);
    }

    /**
     * Update pelanggan - Admin & Kasir
     * PUT /api/pelanggan/{id}
     */
    public function updatePelanggan(Request $request, $id)
    {
        $pelanggan = Pelanggan::find($id);

        if (!$pelanggan) {
            return response()->json([
                'success' => false,
                'message' => 'Pelanggan tidak ditemukan'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'nama' => 'sometimes|required|string|max:255',
            'alamat' => 'sometimes|required|string',
            'no_telp' => 'sometimes|required|string|max:20'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        $pelanggan->update($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Pelanggan berhasil diupdate',
            'data' => $pelanggan
        ]);
    }

    /**
     * Delete pelanggan - Admin & Kasir
     * DELETE /api/pelanggan/{id}
     */
    public function deletePelanggan($id)
    {
        $pelanggan = Pelanggan::find($id);

        if (!$pelanggan) {
            return response()->json([
                'success' => false,
                'message' => 'Pelanggan tidak ditemukan'
            ], 404);
        }

        $pelanggan->delete();

        return response()->json([
            'success' => true,
            'message' => 'Pelanggan berhasil dihapus'
        ]);
    }

    /**
     * ============================================
     * TRANSAKSI MANAGEMENT (Admin & Kasir)
     * ============================================
     */
    
    /**
     * Get all transaksi
     * GET /api/transaksi?status=&outlet_id=&start_date=&end_date=
     */
    public function getTransaksi(Request $request)
    {
        $query = Transaksi::with(['outlet', 'member', 'pelanggan', 'user', 'detailTransaksis.paket']);

        // Filter by status
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        // Filter by outlet
        if ($request->has('outlet_id')) {
            $query->where('outlet_id', $request->outlet_id);
        }

        // Filter by date range
        if ($request->has('start_date') && $request->has('end_date')) {
            $query->whereBetween('tanggal', [$request->start_date, $request->end_date]);
        }

        $transaksis = $query->orderBy('tanggal', 'desc')->get();

        return response()->json([
            'success' => true,
            'data' => $transaksis
        ]);
    }

    /**
     * Get transaksi by ID
     * GET /api/transaksi/{id}
     */
    public function getTransaksiById($id)
    {
        $transaksi = Transaksi::with(['outlet', 'member', 'pelanggan', 'user', 'detailTransaksis.paket'])
            ->find($id);

        if (!$transaksi) {
            return response()->json([
                'success' => false,
                'message' => 'Transaksi tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $transaksi
        ]);
    }

    /**
     * Create transaksi - Admin & Kasir
     * POST /api/transaksi
     */
    public function createTransaksi(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'outlet_id' => 'required|exists:outlets,id',
            'member_id' => 'nullable|exists:members,id',
            'pelanggan_id' => 'nullable|exists:pelanggans,id',
            'tanggal' => 'required|date',
            'batas_waktu' => 'required|date',
            'biaya_tambahan' => 'nullable|numeric',
            'diskon' => 'nullable|numeric',
            'pajak' => 'nullable|numeric',
            'status' => 'required|in:baru,proses,selesai,diambil',
            'dibayar' => 'required|in:dibayar,belum_dibayar',
            'detail' => 'required|array|min:1',
            'detail.*.paket_id' => 'required|exists:pakets,id',
            'detail.*.qty' => 'required|numeric|min:1',
            'detail.*.keterangan' => 'nullable|string'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        DB::beginTransaction();
        try {
            // Generate kode invoice
            $kodeInvoice = 'INV-' . date('Ymd') . '-' . str_pad(Transaksi::whereDate('tanggal', date('Y-m-d'))->count() + 1, 4, '0', STR_PAD_LEFT);

            // Create transaksi
            $transaksi = Transaksi::create([
                'outlet_id' => $request->outlet_id,
                'member_id' => $request->member_id,
                'pelanggan_id' => $request->pelanggan_id,
                'kode_invoice' => $kodeInvoice,
                'tanggal' => $request->tanggal,
                'batas_waktu' => $request->batas_waktu,
                'tanggal_bayar' => $request->dibayar === 'dibayar' ? now() : null,
                'biaya_tambahan' => $request->biaya_tambahan ?? 0,
                'diskon' => $request->diskon ?? 0,
                'pajak' => $request->pajak ?? 0,
                'status' => $request->status,
                'dibayar' => $request->dibayar,
                'user_id' => $request->user()->id
            ]);

            // Create detail transaksi
            foreach ($request->detail as $detail) {
                DetailTransaksi::create([
                    'transaksi_id' => $transaksi->id,
                    'paket_id' => $detail['paket_id'],
                    'qty' => $detail['qty'],
                    'keterangan' => $detail['keterangan'] ?? null
                ]);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Transaksi berhasil dibuat',
                'data' => $transaksi->load(['outlet', 'member', 'pelanggan', 'user', 'detailTransaksis.paket'])
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Gagal membuat transaksi: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update transaksi - Admin & Kasir
     * PUT /api/transaksi/{id}
     */
    public function updateTransaksi(Request $request, $id)
    {
        $transaksi = Transaksi::find($id);

        if (!$transaksi) {
            return response()->json([
                'success' => false,
                'message' => 'Transaksi tidak ditemukan'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'batas_waktu' => 'sometimes|date',
            'biaya_tambahan' => 'sometimes|numeric',
            'diskon' => 'sometimes|numeric',
            'pajak' => 'sometimes|numeric',
            'status' => 'sometimes|in:baru,proses,selesai,diambil',
            'dibayar' => 'sometimes|in:dibayar,belum_dibayar'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        $data = $request->only(['batas_waktu', 'biaya_tambahan', 'diskon', 'pajak', 'status', 'dibayar']);
        
        // Update tanggal_bayar jika status dibayar berubah
        if ($request->has('dibayar') && $request->dibayar === 'dibayar' && $transaksi->dibayar !== 'dibayar') {
            $data['tanggal_bayar'] = now();
        }

        $transaksi->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Transaksi berhasil diupdate',
            'data' => $transaksi->load(['outlet', 'member', 'pelanggan', 'user', 'detailTransaksis.paket'])
        ]);
    }

    /**
     * Delete transaksi - Admin only
     * DELETE /api/transaksi/{id}
     */
    public function deleteTransaksi($id)
    {
        $transaksi = Transaksi::find($id);

        if (!$transaksi) {
            return response()->json([
                'success' => false,
                'message' => 'Transaksi tidak ditemukan'
            ], 404);
        }

        DB::beginTransaction();
        try {
            // Delete detail first
            $transaksi->detailTransaksis()->delete();
            // Delete transaksi
            $transaksi->delete();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Transaksi berhasil dihapus'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus transaksi: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * ============================================
     * LAPORAN (Admin, Kasir, Owner)
     * ============================================
     */
    
    /**
     * Generate dashboard report
     * GET /api/laporan/dashboard?start_date=&end_date=&outlet_id=
     */
    public function laporanDashboard(Request $request)
{
    // UBAH INI - Jangan pakai filter tanggal default
    $startDate = $request->get('start_date');
    $endDate = $request->get('end_date');
    
    $outletId = $request->get('outlet_id');

    // Query transaksi
    $query = Transaksi::query();
    
    // Hanya filter tanggal jika parameter diberikan
    if ($startDate && $endDate) {
        $query->whereBetween('tanggal', [$startDate, $endDate]);
    }
    
    if ($outletId) {
        $query->where('outlet_id', $outletId);
    }

    $transaksis = $query->with('detailTransaksis.paket')->get();

    $totalPendapatan = $transaksis->where('dibayar', 'dibayar')->sum(function ($t) {
        return $this->calculateTotal($t);
    });

    $data = [
        'total_pendapatan' => $totalPendapatan,
        'total_transaksi' => $transaksis->where('dibayar', 'dibayar')->count(), // Hitung yang dibayar saja
        'transaksi_pending' => $transaksis->whereIn('status', ['baru', 'proses'])->count(),
        'transaksi_selesai' => $transaksis->where('status', 'selesai')->count(),
        'total_outlet' => Outlet::count(),
        'total_pelanggan' => Pelanggan::count(),
        'total_member' => Member::count()
    ];

    return response()->json([
        'success' => true,
        'data' => $data
    ]);
}

    /**
     * Generate transaksi report
     * GET /api/laporan/transaksi?start_date=&end_date=&outlet_id=
     */
    public function laporanTransaksi(Request $request)
    {
        $startDate = $request->get('start_date', Carbon::today());
        $endDate = $request->get('end_date', Carbon::today()->endOfDay());
        $outletId = $request->get('outlet_id');

        $query = Transaksi::with(['outlet', 'member', 'pelanggan', 'user', 'detailTransaksis.paket'])
            ->whereBetween('tanggal', [$startDate, $endDate]);
        
        if ($outletId) {
            $query->where('outlet_id', $outletId);
        }

        $transaksis = $query->get();

        $statusBreakdown = $transaksis->groupBy('status')->map->count();
        $outletBreakdown = $transaksis->groupBy(function($item) {
            return $item->outlet ? $item->outlet->nama : 'Tidak ada outlet';
        })->map->count();

        return response()->json([
            'success' => true,
            'data' => [
                'transaksis' => $transaksis,
                'total_transaksi' => $transaksis->count(),
                'status_breakdown' => $statusBreakdown,
                'outlet_breakdown' => $outletBreakdown
            ]
        ]);
    }

    /**
     * Generate keuangan report
     * GET /api/laporan/keuangan?start_date=&end_date=&outlet_id=
     */
    public function laporanKeuangan(Request $request)
    {
        $startDate = $request->get('start_date', Carbon::today());
        $endDate = $request->get('end_date', Carbon::today()->endOfDay());
        $outletId = $request->get('outlet_id');

        $query = Transaksi::with('detailTransaksis.paket')
            ->whereBetween('tanggal', [$startDate, $endDate]);
        
        if ($outletId) {
            $query->where('outlet_id', $outletId);
        }

        $transaksis = $query->get();

        $totalPendapatan = 0;
        $totalBiayaTambahan = 0;
        $totalDiskon = 0;
        $totalPajak = 0;

        $transaksisDibayar = $transaksis->where('dibayar', 'dibayar');

        foreach ($transaksisDibayar as $t) {
            $subtotal = 0;
            foreach ($t->detailTransaksis as $detail) {
                $subtotal += $detail->paket->harga * $detail->qty;
            }
            
            $totalPendapatan += $subtotal + $t->biaya_tambahan - $t->diskon + $t->pajak;
            $totalBiayaTambahan += $t->biaya_tambahan;
            $totalDiskon += $t->diskon;
            $totalPajak += $t->pajak;
        }

        $pendapatanPerOutlet = $transaksisDibayar->groupBy('outlet_id')->map(function($items) {
            $total = 0;
            foreach ($items as $t) {
                $total += $this->calculateTotal($t);
            }
            return [
                'outlet_name' => $items->first()->outlet->nama ?? 'Unknown',
                'total' => $total,
                'count' => $items->count()
            ];
        })->values();

        return response()->json([
            'success' => true,
            'data' => [
                'total_pendapatan' => $totalPendapatan,
                'total_biaya_tambahan' => $totalBiayaTambahan,
                'total_diskon' => $totalDiskon,
                'total_pajak' => $totalPajak,
                'total_transaksi' => $transaksisDibayar->count(),
                'transaksi_belum_dibayar' => $transaksis->where('dibayar', 'belum_dibayar')->count(),
                'pendapatan_per_outlet' => $pendapatanPerOutlet
            ]
        ]);
    }

    /**
     * Generate paket terlaris report
     * GET /api/laporan/paket-terlaris?start_date=&end_date=&outlet_id=&limit=10
     */
    public function laporanPaketTerlaris(Request $request)
    {
        $startDate = $request->get('start_date', Carbon::today());
        $endDate = $request->get('end_date', Carbon::today()->endOfDay());
        $outletId = $request->get('outlet_id');
        $limit = $request->get('limit', 10);

        $query = DetailTransaksi::with(['paket', 'transaksi'])
            ->whereHas('transaksi', function($q) use ($startDate, $endDate, $outletId) {
                $q->whereBetween('tanggal', [$startDate, $endDate]);
                if ($outletId) {
                    $q->where('outlet_id', $outletId);
                }
            });

        $details = $query->get();

        $paketTerlaris = $details->groupBy('paket_id')->map(function($items) {
            $paket = $items->first()->paket;
            return [
                'paket_id' => $paket->id,
                'nama_paket' => $paket->nama_paket,
                'jenis_paket' => $paket->jenis_paket,
                'harga' => $paket->harga,
                'total_qty' => $items->sum('qty'),
                'total_transaksi' => $items->count(),
                'total_pendapatan' => $items->sum(function($item) {
                    return $item->paket->harga * $item->qty;
                })
            ];
        })->sortByDesc('total_qty')->take($limit)->values();

        return response()->json([
            'success' => true,
            'data' => $paketTerlaris
        ]);
    }

    /**
     * Helper function to calculate total transaksi
     */
    private function calculateTotal($transaksi)
    {
        $subtotal = 0;
        foreach ($transaksi->detailTransaksis as $detail) {
            $subtotal += $detail->paket->harga * $detail->qty;
        }
        
        return $subtotal + $transaksi->biaya_tambahan - $transaksi->diskon + $transaksi->pajak;
    }
}
