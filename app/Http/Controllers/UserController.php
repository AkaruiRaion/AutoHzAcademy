<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Course;
use App\Models\Order;
use App\Models\RoleOrder;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function register()
    {
        return view('pages.users.register');
    }

    public function reg(Request $request)
    {
        $request->validate([
            'fio' => 'required|string|min:3',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
        ], [
            'fio.required' => 'Поле обязательно для заполнения',
            'fio.min' => 'Поле должно быть не менее 3 символов',
            'email.required' => 'Поле обязательно для заполнения',
            'email.unique' => 'Пользователь с таким Email уже существует',
            'password.required' => 'Поле обязательно для заполнения',
            'password.min' => 'Поле Пароль должно быть не менее 6 символов',
            'password.confirmed' => 'Поля Пароль и Подтверждение пароля должны совпадать',
        ]);

        User::create([
            'fio' => $request->fio,
            'email' => $request->email,
            'password' => bcrypt($request->password),
        ]);

        return redirect()->route('login')->with('success', 'Вы успешно зарегистрировались!');
    }

    public function login()
    {
        return view('pages.users.login');
    }

    public function log(Request $request)
    {
        $data = $request->validate([
            'email' => 'required|email|exists:users,email',
            'password' => 'required|min:6',
        ], [
            'email.required' => 'Поле обязательно для заполнения',
            'email.exists' => 'Пользователь с таким Email не найден',
            'password.required' => 'Поле обязательно для заполнения',
        ]);

        if (auth()->attempt($data)) {
            $request->session()->regenerate();
            return redirect()->route('home')->with('success', 'Вы успешно авторизовались!');
        } else {
            return redirect()->back()->withErrors('login', 'неверные данные');
        }

    }

    public function exit()
    {
        auth()->logout();
        session()->invalidate();
        session()->regenerateToken();
        return redirect()->route('home');
    }

    public function showProfile()
    {
        $orders = Order::where('user_id', auth()->id())->orderBy('created_at', 'desc')->get();
        return view('pages.users.profile', compact('orders'));
    }

    public function editProfile(Request $request)
    {
        return view('pages.users.editProfile');
    }

    public function updateProfile(Request $request)
    {
        $data = $request->validate([
            'fio' => 'required|string|min:3',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ], [
            'fio.required' => 'Поле обязательно для заполнения',
            'fio.min' => 'Поле должно быть не менее 3 символов',
            'image.image' => 'Файл должно быть изображением',
            'image.mimes' => 'Неверный формат изображения',
            'image.max' => 'Размер изображения не должен превышать 2 МБ',
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = 'storage/' . $request->file('image')->store('users', 'public');
        }

        auth()->user()->update($data);

        return redirect()->route('profile')->with('success', 'Профиль успешно обновлен!');
    }

    public function editRole($id)
    {
        $user = User::find($id);
        return view('pages.users.edit', compact('user'));
    }

    public function updateRole(Request $request, $id)
    {
        $user = User::find($id);
        $user->role = $request->input('role');
        $user->save();
        return redirect()->route('admin.users')->with('success', 'Роль пользователя успешно обновлена!');
    }

    public function deleteUser($id)
    {
        $user = User::find($id);
        return view('pages.users.delete', compact('user'));
    }

    public function destroyUser($id)
    {
        $user = User::find($id);
        $user->status = 'blocked';
        $user->save();
        return redirect()->route('admin.users')->with('success', 'Пользователь успешно заблокирован!');
    }

    public function showAdmin(Request $request)
    {
        $categories = Category::all();
        $query = Course::query();

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->input('search') . '%');
        }
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->input('category_id'));
        }
        $courses = $query->orderBy('updated_at', 'desc')->paginate(5)->appends(['search' => $request->input('search'), 'category_id' => $request->input('category_id')]);

        return view('pages.admin.admin', compact('courses', 'categories'));
    }
    public function showUsers(Request $request)
    {
        $query = User::query();

        if ($request->filled('search')) {
            $query->where('fio', 'like', '%' . $request->input('search') . '%');
        }

        $users = $query->paginate(5)->appends(['search' => $request->input('search')]);

        return view('pages.admin.users', compact('users'));
    }

    public function showWorkers(Request $request)
    {
        $orders = RoleOrder::paginate(5);

        return view('pages.admin.workers', compact('orders'));
    }

    public function roleOrder(Request $request)
    {
        $data = $request->validate([
            'email' => 'required|email',
            'role' => 'required',
            'comment' => 'required|string|max:255',
        ], [
            'email.required' => 'Поле обязательно для заполнения',
            'email.email' => 'Поле должно быть в формате email',
            'role.required' => 'Поле обязательно для заполнения',
            'comment.required' => 'Поле обязательно для заполнения',
        ]);

        RoleOrder::create($data);

        return redirect()->route('home')->withFragment('#action')->with('success', 'Заявка успешно отправлена!');
    }


}
