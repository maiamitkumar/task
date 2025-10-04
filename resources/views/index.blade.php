<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TEST APP</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="Container">
        <h1>Final Output Result</h1>
        <div class="flex justify-between">
            <h2>Customers List</h2>

            <div class="flex gap-2 5 items-center">
                <form action="{{ route('outputs.index') }}" method="GET">
                    <input
                        type="text"
                        name="search"
                        placeholder="Search Here....3"
                        value="{{ $search }}"
                    >

                    <button
                        type="submit"
                        class="bg-gray-800"
                    >
                        Search
                    </button>

                    <a
                        href="{{ route('outputs.reset') }}"
                        class="bg-gray-600"
                    >
                        Reset
                    </a>
                </form>
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <td>Sl.No</td>
                    <td>First Name</td>
                    <td>Last Name</td>
                    <td>City</td>
                    <td>Country</td>
                    <td>Mobile number</td>
                    <td>Date & Time</td>
                </tr>
            </thead>

            <tbody>
                @foreach($outputs as $item)
                    <tr>
                        <td>{{}}</td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>
                @empty
                    <tr>
                        <td colsapn="7">No Records found</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</body>
</html>