<x-layouts.app title="Edit Student">

    <h1>Edit Student</h1>

    <x-students.form
        :action="route('students.update', $student)"
        method="PUT"
        :student="$student"
    />

</x-layouts.app>