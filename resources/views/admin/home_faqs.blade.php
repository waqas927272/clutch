@extends('layouts.admin')

@section('content')
    <style>
         article #delete_btn{
            margin-left: 10px;
         }
        article .container {
            max-width: 100%;
            border-radius: 18px;
            border: 1px solid #B3B6DA;
            background: #FFF;
            padding: 32px 24px;
            margin-top: 32px;
        }

        article .mainTop {
            padding-bottom: 10px;
            display: flex;
            align-items: center;
            border-bottom: 1px solid #E0E0E0;
        }

        article .mainTop h2 {
            font-size: 20px;
            font-family: 'Rubik', sans-serif;
            font-weight: 600;
            line-height: 26px;
            color: #141F2B;
            margin-left: 13px;
        }

        article .questions {
            margin: 16px 26px 32px;
        }

        article .questions .questionContainer {
            display: flex;
            flex-direction: column;
            gap: 8px;

            margin: 8px 0;
        }

        article .addQuestion .text,
        article .questions .questionContainer .text {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        article .addQuestion .text p,
        article .questions .questionContainer .text p {
            color: #727272;
            font-family: 'Rubik', sans-serif;
            font-size: 16px;
            font-weight: 500;
            line-height: 32.051px;
        }

        article .addQuestion .text .box,
        article .questions .questionContainer .text .box {
            padding: 12px 24px;
            border-radius: 10px;
            border: 1px solid #B3B6DA;
            background: #FFF;

        }

        article .questions .questionContainer .text .box p {
            color: #8F92A1;
            font-family: 'Rubik', sans-serif;
            font-size: 18px;
            font-weight: 400;
            line-height: 24px;
        }

        article .questions .questionContainer .text .box h2 {
            color: #141F2B;
            font-family: 'Rubik', sans-serif;
            font-size: 18px;
            font-weight: 600;
            line-height: normal;
        }

        article .addQuestion {
            margin: 0 26px;
        }

        article .addQuestion button {
            padding: 10px 30px;
            border-radius: 10px;
            border: 1px solid #336AEA;
            background: #FFF;
            font-size: 16px;
            font-weight: 500;
            color: #336AEA;
            margin-bottom: 42px;
        }

        article .addQuestion .text {}

        article .addQuestion .text .box {
            height: max-content;
            padding: 0;
        }

        article .addQuestion .text .box textarea,
        article .addQuestion .text .box input {
            font-size: 16px;
            height: 46px;
            color: #727272;
            width: 100%;
            border: 0;
            outline: none;
            background: transparent;
        }

        article .addQuestion .text .box textarea {
            height: 106px;
        }

        article .mainTop .tabButtons {
            display: flex;
            justify-content: flex-start;
            gap: 16px;
            align-items: center;
            margin-left: 16px;
        }

        article .mainTop .tabButtons .active {
            padding: 10px 20px;
            background: #336AEA;
            font-size: 16px;
            color: white;
            border: 0;
            border-radius: 50px;
        }

        article #delete_btn {
            padding: 10px 30px;
            border-radius: 10px;
            border: 1px solid #336AEA;
            background: #FFF;
            font-size: 16px;
            font-weight: 500;
            color: #336AEA;
            float: right;
            /* margin-bottom: 42px; */
        }
        .dropdownNav:nth-child(9) .accordion .link.active .active{
            color: #336aea !important;
        }
        
         .dropdownNav:nth-child(9) .accordion .link.active .active .img{
            display: none !important
        }
        .dropdownNav:nth-child(9) .accordion .link.active .active .hover-img{
            display: flex !important;
        }
        @media screen and (max-width: 1169px) {
            article{
                padding-top: 120px !important;
            }
        }
        @media screen and (max-width: 850px){
            article .mainTop{
                flex-direction: column;
                align-items: flex-start;
                gap: 10px;
            }
        }
        @media screen and (max-width: 768px){
            article .mainTop .tabButtons {
                display: flex;
                justify-content: flex-start;
                gap: 10px;
                align-items: center;
                margin-left: 10px;
                flex-wrap: wrap;
            }
            article {
                padding-top: 60px !important;
            }
            article .container{
                padding: 0 !important;
                border-radius: 0px !important;
            }
            article .addQuestion button,
            article #delete_btn{
                border-radius: 0px !important;
            }
            article .mainTop h2{
                font-size: 20px;
                margin-left: 0px !important;
                padding: 12px;
                width: 100%;
                color: #fff;
                text-align: center;
                background: #336AEA;
                font-family: 'Rubik', sans-serif;
                font-weight: 600;
                line-height: 26px;
            }
            article .addQuestion,
            article .questions{
                padding: 0px 20px;
            }
            article .addQuestion button{
                margin-bottom: 0px !important;
            }
            article .mainTop .tabButtons a{
                border-radius: 0;
                height: 35px;
                padding: 0px 10px;
                color: #336AEA;
                background: #fff;
                border: 1px solid #336AEA;
                display: flex;
                align-items: center;
                justify-content: center;
            }
            article .mainTop .tabButtons a.active{
                color: #FFF;
                border-radius: 0;
                font-weight: 500;
                background: #336AEA;
            }
            article .addQuestion .text .box, article .questions .questionContainer .text .box {
                padding: 12px 24px;
                border-radius: 0px;
                border: 1px solid #B3B6DA;
                background: #FFF;
            }
        }
    </style>
    <article>
        <div class="container">

            <div class="mainTop">
                <h2>Frequently Asked Questions</h2>
                <div class="tabButtons">
                    @include('admin.faqs_tabs.faq_tabs')
                </div>
            </div>
            <div class="questions">

                @if (count($faqs) > 0)
                    @foreach ($faqs as $key => $faq)
                        <button type="button" id="delete_btn" onclick="deleteAnswer({{ $faq->id }})">Delete</button>
                        <div class="questionContainer">
                            <div class="text">
                                <p>Question No: {{ $key + 1 }}</p>
                                <div class="box">
                                    <h2>{{ $faq->question ?? '' }}</h2>
                                </div>
                            </div>
                            <div class="text">
                                <p>Answer: </p>
                                <div class="box">
                                    <p>{{ $faq->answer ?? '' }}</p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @endif

                {{-- <div class="questionContainer">
                    <div class="text">
                        <p>Question No: 01</p>
                        <div class="box">
                            <h2>Gorem ipsum dolor sit amet, consecte?</h2>
                        </div>
                    </div>
                    <div class="text">
                        <p>Answer: </p>
                        <div class="box">
                            <p>Jorem ipsum dolor sit amet, consectetur adipiscing elit. Etiam eu turpis molestie, dictum est
                                a, mattis tellus. Sed dignissim, metus nec fringilla accumsan, risus sem sollicitudin lacus,
                                ut interdum tellus elit sed risus. Maecenas eget condimentum velit, sit amet feugiat lectus.
                                Class aptent taciti sociosqu ad litora torquent per conubia nostra, per inceptos himenaeos.
                                Praesent auctor purus luctus enim egestas, ac scelerisque ante pulvinar. Donec ut rhoncus
                                ex. Suspendisse ac rhoncus nisl, eu tempor urna. Curabitur vel bibendum lorem. Morbi
                                convallis convallis diam sit amet lacinia. Aliquam in elementum tellus.</p>
                        </div>
                    </div>
                </div>
                <div class="questionContainer">
                    <div class="text">
                        <p>Question No: 01</p>
                        <div class="box">
                            <h2>Gorem ipsum dolor sit amet, consecte?</h2>
                        </div>
                    </div>
                    <div class="text">
                        <p>Answer: </p>
                        <div class="box">
                            <p>Jorem ipsum dolor sit amet, consectetur adipiscing elit. Etiam eu turpis molestie, dictum est
                                a, mattis tellus. Sed dignissim, metus nec fringilla accumsan, risus sem sollicitudin lacus,
                                ut interdum tellus elit sed risus. Maecenas eget condimentum velit, sit amet feugiat lectus.
                                Class aptent taciti sociosqu ad litora torquent per conubia nostra, per inceptos himenaeos.
                                Praesent auctor purus luctus enim egestas, ac scelerisque ante pulvinar. Donec ut rhoncus
                                ex. Suspendisse ac rhoncus nisl, eu tempor urna. Curabitur vel bibendum lorem. Morbi
                                convallis convallis diam sit amet lacinia. Aliquam in elementum tellus.</p>
                        </div>
                    </div>
                </div>
                <div class="questionContainer">
                    <div class="text">
                        <p>Question No: 01</p>
                        <div class="box">
                            <h2>Gorem ipsum dolor sit amet, consecte?</h2>
                        </div>
                    </div>
                    <div class="text">
                        <p>Answer: </p>
                        <div class="box">
                            <p>Jorem ipsum dolor sit amet, consectetur adipiscing elit. Etiam eu turpis molestie, dictum est
                                a, mattis tellus. Sed dignissim, metus nec fringilla accumsan, risus sem sollicitudin lacus,
                                ut interdum tellus elit sed risus. Maecenas eget condimentum velit, sit amet feugiat lectus.
                                Class aptent taciti sociosqu ad litora torquent per conubia nostra, per inceptos himenaeos.
                                Praesent auctor purus luctus enim egestas, ac scelerisque ante pulvinar. Donec ut rhoncus
                                ex. Suspendisse ac rhoncus nisl, eu tempor urna. Curabitur vel bibendum lorem. Morbi
                                convallis convallis diam sit amet lacinia. Aliquam in elementum tellus.</p>
                        </div>
                    </div>
                </div>
                <div class="questionContainer">
                    <div class="text">
                        <p>Question No: 01</p>
                        <div class="box">
                            <h2>Gorem ipsum dolor sit amet, consecte?</h2>
                        </div>
                    </div>
                    <div class="text">
                        <p>Answer: </p>
                        <div class="box">
                            <p>Jorem ipsum dolor sit amet, consectetur adipiscing elit. Etiam eu turpis molestie, dictum est
                                a, mattis tellus. Sed dignissim, metus nec fringilla accumsan, risus sem sollicitudin lacus,
                                ut interdum tellus elit sed risus. Maecenas eget condimentum velit, sit amet feugiat lectus.
                                Class aptent taciti sociosqu ad litora torquent per conubia nostra, per inceptos himenaeos.
                                Praesent auctor purus luctus enim egestas, ac scelerisque ante pulvinar. Donec ut rhoncus
                                ex. Suspendisse ac rhoncus nisl, eu tempor urna. Curabitur vel bibendum lorem. Morbi
                                convallis convallis diam sit amet lacinia. Aliquam in elementum tellus.</p>
                        </div>
                    </div>
                </div> --}}

            </div>

            <div class="addQuestion" style="margin-top: 10px;">
                <button onclick="addQuestion()">Add Question</button>

                <form action="{{ route('admin.faqs.store') }}" method="POST">

                    @csrf

                    <input type="hidden" name="type" value="home">

                    <div id="question_box">

                    </div>


                    <div style="display: flex;">
                        <button type="submit" style="margin-top: 20px; display: none;" id="submit_button">Submit</button>
                        <button type="button" onclick="deleteQuestion()"
                            style="margin-top: 20px; display: none; margin-left: 10px;" id="delete_button">Delete</button>
                    </div>
                </form>
            </div>
        </div>

    </article>
@endsection

<script>
    var questionCounter = 0;

    function addQuestion() {
        questionCounter++;

        var questionDiv = document.createElement('div');
        questionDiv.className = 'question';

        var html = `<div class="text">
                    <p>Question No: ${questionCounter}</p>
                    <div class="box">
                        <input type="text" name="question[]" required>
                    </div>
                </div>
                <div class="text" style="margin-top: 8px;">
                    <p>Answer:</p>
                    <div class="box">
                        <textarea name="answer[]" cols="30" rows="10" required></textarea>
                    </div>
                </div>`;

        questionDiv.innerHTML = html;

        document.getElementById('question_box').appendChild(questionDiv);

        // Show the submit button
        document.getElementById('submit_button').style.display = 'block';
        document.getElementById('delete_button').style.display = 'block';
    }

    function deleteQuestion() {
        var questionBox = document.getElementById('question_box');

        // Check if there are any questions to delete
        if (questionCounter > 0) {
            // Remove the last question directly
            var lastQuestion = questionBox.lastElementChild;

            if (lastQuestion && lastQuestion.classList.contains('question')) {
                lastQuestion.remove();

                // Decrement the question counter
                questionCounter--;

                // Hide the submit button if there are no more questions
                if (questionCounter === 0) {
                    document.getElementById('submit_button').style.display = 'none';
                    document.getElementById('delete_button').style.display = 'none';
                }
            }
        }
    }

    function deleteAnswer(id) {
        // Show a confirmation alert
        var isConfirmed = confirm("Are you sure you want to delete this Question ?");

        // If the user confirms, proceed with the AJAX call
        if (isConfirmed) {
            $.ajax({
                type: 'GET',
                url: '{{ route('admin.faqs.delete') }}',
                data: {
                    id: id,
                },
                success: function(response) {

                    if (response.success == true) {
                        notifier.success('FAQs delete successfully');
                        setTimeout(() => {
                            window.location.reload();
                        }, 1000);
                    } else {
                        notifier.alert('FAQs not deleted');
                    }
                },
                error: function(xhr, status, error) {
                    notifier.alert('Somthing went wrong');
                }
            });
        }
    }
    window.addEventListener("DOMContentLoaded", function() {
        setTimeout(()=>{
            document.querySelector('#aside .admin_primary_nav .dropdownNav:nth-child(9) .accordion').classList.add("active")
        }, 200)
    }, false);
</script>
