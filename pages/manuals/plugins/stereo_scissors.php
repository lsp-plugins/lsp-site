<?php
	plugin_header();
	$m      =   ($PAGE == 'stereo_scissors_mono') ? 'm' : 's';
?>

<p>
	This plugin allows to manipulate stereo signal parameters like Mid/Side balance,
	Panning and Balance, stereo field rotation and more.
</p>
<p>
	The overall processing chain consists of six consequent stages:
</p>
<ul>
	<li>Input gain control with possible clipping.</li>
	<li>Control over stereo signal present as Left and Right channels.</li>
	<li>Transform of the Stereo signal to Mid/Side signal.</li>
	<li>Control over stereo signal present as Mid and Side channels.</li>
	<li>Transform of the resulted Mid/Side signal back to the stereo signal.</li>
	<li>Output gain control with possible clipping.</li>
</ul>

<p>Additionally, a wide range of metering parameters for the output signal is available:</p>
<ul>
	<li>Correlation between left and right channels.</li>
	<li>Balance between left/right and mid/side signal.</li>
	<li>RMS and TruePeak meter.</li>
	<li>Different kinds of loudness: Momentary, Short-Term, Long and Integrated.</li>
</ul>

<p><b>Metering</b> section:</p>
<ul>
	<li><b>Stereo</b> - audio signal is being output as a regular stereo.</li>
	<li><b>Reverse Stereo</b> - the left and right audio channels of the stereo output are swapped together.</li>
	<li><b>Mono</b> - both left and right outputs contain audio signal converted to mono (or Mid part of the signal).</li>
	<li><b>Side</b> - both left and right outputs contain the side part of the signal.</li>
	<li><b>Sides</b> - the left stereo output contains the side part of the output signal, the right stereo output
	 contains the phase-inverted side of the output signal.</li>
	<li><b>Mid/Side</b> - the left stereo output contains the mid part of signal, the right stereo output contains the side part of the signal.</li>
	<li><b>Side/Mid</b> - the left stereo output contains the side part of signal, the right stereo output contains the mid part of the signal.</li>
	<li><b>Left</b> - the left and right stereo outputs contain only the left channel of the signal.</li>
	<li><b>Right</b> - the left and right stereo outputs contain only the right channel of the signal.</li>
	<li><b>Left Only</b> - the right stereo output is muted.</li>
	<li><b>Right Only</b> - the left stereo output is muted.</li>
	
	<li><b>Correlation</b> - the correlation between left and right channels for both input and output signals.</li>
	<li><b>Balance L/R</b> - the balance between left and right channels for both input and output signals.</li>
	<li><b>Balance M/S</b> - the balance between mid and side channels for both input and output signals.</li>
	<li><b>Signal RMS</b> - the RMS value of the signal measured for both input and output signals.</li>
	<li><b>Signal TP</b> - the True Peak value measured for both input and output signals.</li>
	<li><b>Loudness M</b> - the Momentary loudness measured for both input and output signals.</li>
	<li><b>Loudness S</b> - the Short-Term loudness measured for both input and output signals.</li>
	<li><b>Loudness L</b> - the Long period loudness measured for both input and output signals.</li>
	<li><b>Loudness I</b> - the Integrated loudness measured for both input and output signals.</li>
	
	<li><b>In</b> - the button that enables display of meters for input signal.</li>
	<li><b>Out</b> - the button that enables display of meters for output signal.</li>
	<li><b>Metering Pre</b> - the metering is performed before the transformation of output signal controlled by 'Reverse Stereo', 'Mono' and other buttons takes the effect.
	<li><b>Metering Post</b> - the metering is performed after the transformation of output signal controlled by 'Reverse Stereo', 'Mono' and other buttons takes the effect.
</li>

<p><b>Analysis</b> section:</p>
<ul>
	<li><b>Goniometer graph</b> - displays the stereo image of input and output signals.</li>
	<li><b>In</b> - the button that enables display of input signal's stereo image on the goniometer graph.</li>
	<li><b>Out</b> - the button that enables display of output signal's stereo image on the goniometer graph.</li>
	<li><b>History</b> - the maximum history (number of block) for drawing.</li>
	<li><b>Max Dots</b> - the maximum number of dots for drawing.</li>
	<li><b>Zoom</b> - the additional control over the zoom of the goniometer graph.</li>
</ul>

<p><b>Input</b> section:</p>
<ul>
	<li><b>Gain</b> - the gain applied to the input signal.</li>
	<li><b>Trim</b> - the additional delta gain applied to the input signal.</li>
	<li><b>Stereo</b> - the button that makes the plugin to interpret input signal as Left and Right audio channels.</li>
	<li><b>Mono</b> - the button that converts the Left and Right input audio channels into two mono channels (right channel is duplicate of the left one).</li>
	<li><b>Mid/Side</b> - the button that makes the plugin to interpret the first channel of input signal as Mid and the second channel as Side.</li>
	<li><b>Side/Mid</b> - the button that makes the plugin to interpret the first channel of input signal as Side and the second channel as Mid.</li>
	<li><b>Clipping</b> combo - the combo that allows to enable the simple input clipper and choose the form of the clipping function.</li>
	<li><b>Threshold</b> - the clipping threshold, specifies the maximum peak level which never will be crossed by the signal when clipping is enabled.</li>
	<li><b>Knee</b> - the size of the transition knee, specifies the length of the range below the threshold where the clipping function takes the effect.</li>
	<li><b>Reduction meter</b> - the overall gain reduction meter for the input clipper.
</ul>

<p><b>Stereo Adjust</b> tab:</p>
<ul>
	<li><b>Measure</b> - the peak meter that displays the signal at the output of the stereo adjustment chain where the '<b>Measure</b>' button is pressed.</li>
	<li><b>Active</b> - enables the overall processing by this stage.</li>
	<li><b>Phase</b> - Inverts phase of both left and right channels of the stereo signal.</li>
	<li><b>Trim Left</b> - Additional delta gain applied to the left channel.</li>
	<li><b>Trim Right</b> - Additional delta gain applied to the right channel.</li>
	<li><b>Pre-Gain Left</b> - The stage input gain of the left channel.</li>
	<li><b>Pre-Gain Right</b> - The stage input gain of the right channel.</li>
	<li><b>Pre-Gain Phase Left</b> - The phase inversion of the left channel.</li>
	<li><b>Pre-Gain Phase Right</b> - The phase inversion of the right channel.</li>
	<li><b>Pan Left</b> - The independent panning of the left channel.</li>
	<li><b>Pan Right</b> - The independent panning of the right channel.</li>
	<li><b>Pre-Balance</b> - The stage input balance between left and right channels.</li>
	<li><b>Rotate</b> - The rotation of the stereo image in the stereo field.</li>
	<li><b>DC Cut</b> button - The button that enables high-pass filter to perform DC cut.</li>
	<li><b>DC Cut</b> combo - The combo box that allows to control the slope of the DC cut filter.</li>
	<li><b>DC Cut</b> knob - The knob that allows to set up the cut-off frequency of the DC cut filter.</li>
	<li><b>Post-Gain Left</b> - The stage output gain of the left channel.</li>
	<li><b>Post-Gain Right</b> - The stage output gain of the right channel.</li>
	<li><b>Post-Gain Phase Left</b> - The phase inversion of the left channel.</li>
	<li><b>Post-Gain Phase Right</b> - The phase inversion of the right channel.</li>
	<li><b>Post-Balance</b> - The stage output balance between left and right channels.</li>
	<li><b>Delay</b> - The relative delay of the left channel respective to the right channel.</li>
</ul>

<p><b>Mid/Side Adjust</b> tab:</p>
<ul>
	<li><b>Measure</b> - the peak meter that displays the signal at the output of the mid/side adjustment chain where the '<b>Measure</b>' button is pressed.</li>
	<li><b>Active</b> - enables the overall processing by this stage.</li>
	<li><b>Phase</b> - Inverts phase of both left and right channels of the mid/side signal.</li>
	<li><b>Trim Mid</b> - Additional delta gain applied to the mid channel.</li>
	<li><b>Trim Side</b> - Additional delta gain applied to the side channel.</li>
	<li><b>Pre-Gain Mid</b> - The stage input gain of the mid channel.</li>
	<li><b>Pre-Gain Side</b> - The stage input gain of the side channel.</li>
	<li><b>Pre-Gain Phase Mid</b> - The phase inversion of the mid channel.</li>
	<li><b>Pre-Gain Phase Side</b> - The phase inversion of the side channel.</li>
	<li><b>Pan Mid</b> - The independent panning of the mid channel.</li>
	<li><b>Pan Side</b> - The independent panning of the side channel.</li>
	<li><b>Pre-Balance</b> - The stage input balance between mid and side channels.</li>
	<li><b>Rotate</b> - The rotation of the stereo image in the mid/side field.</li>
	<li><b>Side Cut</b> button - The button that enables high-pass filter to perform cut of the side signal.</li>
	<li><b>Side Cut</b> combo - The combo box that allows to control the slope of the Side cut filter.</li>
	<li><b>Side Cut</b> knob - The knob that allows to set up the cut-off frequency of the Side cut filter.</li>
	<li><b>Post-Gain Mid</b> - The stage output gain of the mid channel.</li>
	<li><b>Post-Gain Side</b> - The stage output gain of the side channel.</li>
	<li><b>Post-Gain Phase Mid</b> - The phase inversion of the mid channel.</li>
	<li><b>Post-Gain Phase Side</b> - The phase inversion of the side channel.</li>
	<li><b>Post-Balance</b> - The stage output balance between mid and side channels.</li>
	<li><b>Delay</b> - The relative delay of the mid channel respective to the side channel.</li>
</ul>

<p><b>Output</b> section:</p>
<ul>
	<li><b>Gain</b> - the gain applied to the output signal.</li>
	<li><b>Clipping</b> combo - the combo that allows to enable the simple output clipper and choose the form of the clipping function.</li>
	<li><b>Threshold</b> - the clipping threshold, specifies the maximum peak level which never will be crossed by the signal when clipping is enabled.</li>
	<li><b>Knee</b> - the size of the transition knee, specifies the length of the range below the threshold where the clipping function takes the effect.</li>
	<li><b>Reduction meter</b> - the overall gain reduction meter for the output clipper.
</ul>

