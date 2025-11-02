<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>
    <style>
        body { font-family: Arial; background: #f8f9fa; display: flex; justify-content: center; align-items: center; min-height: 100vh; }
        .form-container { background: white; padding: 30px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); width: 500px; }
        input, select { width: 100%; padding: 10px; margin: 8px 0; border-radius: 5px; border: 1px solid #ccc; }
        button { width: 100%; background: #00bcd4; color: white; padding: 10px; border: none; border-radius: 5px; cursor: pointer; }
        button:hover { background: #0091a7; }
        h2 { text-align: center; margin-bottom: 20px; }
        .errors { color: red; margin-bottom: 15px; }
        img { max-width: 100px; margin-top: 5px; display:block; }
    </style>
</head>
<body>

<div class="form-container">
    <h2>✏️ Edit Student</h2>

    @if ($errors->any())
        <ul class="errors">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="/students/{{ $student->id }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <!-- Profile -->
        <input type="text" name="roll_no" placeholder="Roll Number" value="{{ $student->roll_no }}" required>
        <input type="text" name="first_name" placeholder="First Name" value="{{ $student->first_name }}" required>
        <input type="text" name="middle_name" placeholder="Middle Name" value="{{ $student->middle_name }}">
        <input type="text" name="last_name" placeholder="Last Name" value="{{ $student->last_name }}" required>
        <select name="gender" required>
            <option value="">Select Gender</option>
            <option value="Male" {{ $student->gender=='Male' ? 'selected' : '' }}>Male</option>
            <option value="Female" {{ $student->gender=='Female' ? 'selected' : '' }}>Female</option>
            <option value="Other" {{ $student->gender=='Other' ? 'selected' : '' }}>Other</option>
        </select>

        @if($student->student_image)
            <label>Current Image:</label>
            <img src="{{ asset('storage/'.$student->student_image) }}" alt="Student Image">
        @endif
        <input type="file" name="student_image" accept="image/*">

        <!-- Basic Info -->
        <input type="text" name="father_name" placeholder="Father's Name" value="{{ $student->father_name }}" required>
        <input type="text" name="mother_name" placeholder="Mother's Name" value="{{ $student->mother_name }}" required>
        <input type="text" name="mobile_no" placeholder="Mobile Number" value="{{ $student->mobile_no }}" required>
        <input type="email" name="email" placeholder="Email" value="{{ $student->email }}" required>
        <input type="date" name="dob" value="{{ $student->dob }}">

        <!-- Address -->
        <input type="text" name="correspondence_address" placeholder="Correspondence Address" value="{{ $student->correspondence_address }}" required>
        <input type="text" name="country" placeholder="Country" value="{{ $student->country }}" required>
        <input type="text" name="state" placeholder="State" value="{{ $student->state }}" required>
        <input type="text" name="city" placeholder="City" value="{{ $student->city }}" required>
        <input type="text" name="pincode" placeholder="Pincode" value="{{ $student->pincode }}" required>

        <button type="submit">Save Changes</button>
    </form>
</div>

</body>
</html>
