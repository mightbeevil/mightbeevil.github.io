package Test;

import java.util.*;
import java.math.*;
import java.io.*;

import jargs.gnu.CmdLineParser;

import YaoGC.Wire;
import Utils.*;
import Program.*;

class TestMultiTMServer {
    static BigInteger x, y;
    static Boolean u;
    static Random rnd = new Random();

    private static void printUsage() {
	System.out.println("Usage: java TestMultiTMServer [{-L, --bit-length} L] [{-n} n] [{-j, --joint-size} j] [{-w, --wire-bitlength} w] [{-u, --use-data-file}]");
    }
    private static void process_cmdline_args(String[] args) {
	CmdLineParser parser = new CmdLineParser();
//	CmdLineParser.Option optionL = parser.addIntegerOption('L', "bit-length");
//	CmdLineParser.Option optionN = parser.addIntegerOption('n', "set-size");
//	CmdLineParser.Option optionNComm = parser.addIntegerOption('j', "jont-size");	CmdLineParser.Option optionWireBL = parser.addIntegerOption('w', "wire-bitlength");	CmdLineParser.Option optionData = parser.addBooleanOption('u', "use-data-file");
	try {
	    parser.parse(args);
	}
	catch (CmdLineParser.OptionException e) {
	    System.err.println(e.getMessage());
	    printUsage();
	    System.exit(2);
	}
//	N = ((Integer) parser.getOptionValue(optionN, new Integer(4))).intValue();
//	L = ((Integer) parser.getOptionValue(optionL, new Integer(5))).intValue();
//	nComm = ((Integer) parser.getOptionValue(optionNComm, new Integer(2))).intValue();	Wire.labelBitLength = ((Integer) parser.getOptionValue(optionWireBL, new Integer(80))).intValue();	u = (Boolean) parser.getOptionValue(optionData, new Boolean(false));
    }

    static void generateData() throws Exception {
   	    x = new BigInteger(2, rnd);
	    y = new BigInteger(2, rnd);
		System.out.println("Data:"+x+" "+y+" ");
		System.out.println("Product: ");
//	for (int i = 0; i < nComm; i++) {
	    BigInteger val = x.multiply(y);
//	    do {
//		val = new BigInteger(L, rnd);
//	    } while (isDuplicated(x, N, val) || isDuplicated(y, N, val));

//	    x[i] = val;
//	    y[i] = val;
	    System.out.print(val + " ");

	// //shuffling
	// for (int i = 2; i < N; i++) {
	//     int k = rnd.nextInt(i-1);
	//     BigInteger tmp = x[k]; x[k] = x[i]; x[i] = tmp;
	// }
	System.out.println();
    }

    static void readDataFile() throws Exception {
	FileInputStream ifs = new FileInputStream("data");
	Scanner s = new Scanner(ifs);
//	N = s.nextInt();
//	System.out.println(N);
//	for (int i = 0; i < 1; i++) {
	    x = s.nextBigInteger();
	    y = s.nextBigInteger();
	    System.out.print(x + ", ");
	    System.out.println(y);
//	}
    }


    public static void main(String[] args) throws Exception {
	StopWatch.pointTimeStamp("Starting program");
	process_cmdline_args(args);
	if (u == false)
	    generateData();	else 	    readDataFile();
	
	MultiTMServer siserver = new MultiTMServer(x, y);
	siserver.run();
    }
}