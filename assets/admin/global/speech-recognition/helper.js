var recognition = new webkitSpeechRecognition();
recognition.continuous = true;
recognition.interimResults = true;
recognition.lang = "en-US";

var listening = false;

recognition.onresult = function(event) {
    var interim_transcript = '';
    var final_transcript = '';
    var transcript_id = document.getElementById('speech_recognition_textbox_id').value;
    var selected_language = document.getElementById('speech_recognition_textbox_id').value;
    var microphone_icon_id = document.getElementById('speech_recognition_microphone_id').value;

    for (var i = event.resultIndex; i < event.results.length; ++i) {
      if (event.results[i].isFinal) {
        final_transcript += event.results[i][0].transcript;
         document.getElementById(transcript_id).value = final_transcript;
        start_speaking_toggle(selected_language, transcript_id, microphone_icon_id);
      } else {
        interim_transcript += event.results[i][0].transcript;
            document.getElementById(transcript_id).value = interim_transcript;
      }
    }
    console.log(interim_transcript, final_transcript);

  };

function start_speaking_toggle(selected_language, selected_textbox_id, microphone_icon_id) {
  recognition.lang = selected_language;
  document.getElementById('speech_recognition_language').value = selected_language;
  document.getElementById('speech_recognition_textbox_id').value = selected_textbox_id;
  document.getElementById('speech_recognition_microphone_id').value = microphone_icon_id;
  if(listening) {
    recognition.stop();  
    listening = false;
    document.getElementById(microphone_icon_id).classList.remove("text-success");
  }
  else {
    recognition.start();
    listening = true;
    document.getElementById(microphone_icon_id).classList.add( "text-success");
  }
}
