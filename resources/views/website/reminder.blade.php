@extends('website.layout')
@section('content')

<main>

    <!-- Spotlight -->
    <section class="slice slice-lg bg-gradient-primary">
        <div class="container pt-lg">
            <div class="row">
                <div class="col-lg-11">
                    <h2 class="text-white"> <b>Misinformation Alert - Lets Protect Our Reputation Together</b> </h2>
                    <h5 class=" text-white"><b>Fraud /Scam Emails and messages from people claiming to own ShuleSoft or Providing ShuleSoft Solutions</b></h5>

                </div>
            </div>
        </div>
    </section>

    <section class="slice slice-lg" id="sct-faq">
        <div class="container">
            <div class="row row-grid">

                <div class="col-lg-12 ml-lg-auto" id="section_1">
                <p> <strong>Dear Our Customers,</strong> We're writing to remind you of the importance of protecting your school from misinformation. In today's digital age, false information can be spread quickly and easily through social media and other online platforms, and it can be difficult to control or correct.</p>
                    <p>Most people are aware of what the word misinformation or fake emails means and know these nasty emails exist - there's a ton of information available online already - but because we've seen an increase volume of phishing emails lately, we just wanted to share this post as a friendly reminder to be safe, and include some simple tips in how to protect yourself.</p>
                    <p>
                        Here are a few basic ways that might help you identify a <b>'fake or false'</b> email yourself, particularly if it looks suspicious:
                    </p>
                    <ul>
                        <li>Verify any information that you receive from any sources, especially if it pertains to our company or your School.</li>
                        <li>Review the information in more detail. Are there mistakes/references that might not be clear at first glance? For example, perhaps it mentions services you receive from ShuleSoft that has the wrong information;</li>
                        <li>Be wary of unsolicited emails, sms or phone calls, especially if they contain false or misleading information about our company.</li>
                        <li>Don't click the links, but hover your cursor to preview them ... do they look legitimate? Sometimes the link in the email might say "shulesoft.com" but when you hover your mouse it reveals somethig else;</li>
                        <li>Ask Yourself: was I expecting an email from this person? For example, for our clients: you should never expect to get an email directly from non ShuleSoft  Staff. It should always come from us. We've seen a number of these cleverly crafted emails arrive at our client's inbox that are not legit.</li>
                        <li>The easiest, and still one of the most effective, ways to protect yourself is to validate the email address identity. Compare if email is coming from someone you regularly communication with, compare the new message against older ones</li>
                    </ul>
                    <p><b>NOTE: </b> You may get a message with a spoofed logo and email address to trick you into thinking you can trust the message. Usually, the message is urgent and asks for sensitive information, or inform wrong details. Before you do that, take steps to make sure the person contacting you is who they say they are – not a scammer</p>
                    <p>
                        Review our policies for additional guidance or contact our <b>support team </b> if you have any questions. It is critical that you remain vigilant and knowledgeable about phishing and how you to avoid these emails.
                    </p>
                    <p>
                        At Shulesoft, we take the security and protection of our clients very seriously. We understand the importance of protecting your business from scams and misinformation, and we are committed to providing you with the tools and resources you need to stay safe and secure.
                    </p>
                    <p>
                    We want to assure you that our company, <b>ShuleSoft Limited</b>, is committed to providing accurate and up-to-date information about our products and services. We also want to remind you that if you ever have any concerns or questions about the information regarding our company, please don't hesitate to contact us. We are always here to help you stay safe and protected.
                    </p>
                    <p>
                        In conclusion, This message is a reminder that our company is committed to providing accurate information and also alerts our clients to be aware of misinformation that might be circulating. We also encourages our clients to reach out to our staffs if they have any concerns or questions.
                    </p>
                   
                
                </div>
                <p>
                   <center>
                   <hr>
                    <a href="<?= url('/public/Shulesoft-Customer Letter.pdf') ?>" class="btn btn-sm btn-warning btn-circle"> Company official documents</a>
                   </center>
                </p>

            </div>
            </li>
        </div>
        </div>
        </div>
    </section>
    
</main>

@endsection